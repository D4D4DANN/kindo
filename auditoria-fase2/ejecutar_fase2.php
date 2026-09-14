<?php
// Herramienta DBA de una sola ejecucion por destino. Nunca migra kindo en sitio.
if (PHP_SAPI !== 'cli') { http_response_code(403); exit; }
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
$target = $argv[1] ?? '';
if (!preg_match('/^kindo_fase2_[0-9]{8}_[0-9]{6}$/D', $target)) {
    fwrite(STDERR, "Uso: php ejecutar_fase2.php kindo_fase2_YYYYMMDD_HHMMSS\n"); exit(1);
}
$cn = new mysqli('localhost', 'root', '', 'kindo');
$cn->set_charset('utf8mb4');
$existing = $cn->prepare('SELECT COUNT(*) FROM information_schema.SCHEMATA WHERE SCHEMA_NAME=?');
$existing->bind_param('s', $target); $existing->execute();
if ($existing->get_result()->fetch_row()[0]) { throw new RuntimeException('El destino ya existe; no se sobrescribe.'); }
$tables = array_column($cn->query("SHOW FULL TABLES WHERE Table_type='BASE TABLE'")->fetch_all(), 0);
if (count($tables) !== 10) { throw new RuntimeException('Esquema inesperado: revisar manualmente.'); }
function fingerprint(mysqli $db, array $tables): array {
    $out=[];
    foreach ($tables as $table) {
        $rows=$db->query("SELECT * FROM `$table` ORDER BY 1")->fetch_all(MYSQLI_ASSOC);
        $ddl=$db->query("SHOW CREATE TABLE `$table`")->fetch_row()[1];
        $out[$table]=['count'=>count($rows),'data'=>hash('sha256',serialize($rows)),'ddl'=>hash('sha256',$ddl)];
    }
    return $out;
}
function sqlFile(mysqli $db, string $file): void {
    $delimiter=';'; $buffer='';
    foreach (file($file) as $line) {
        if (preg_match('/^DELIMITER\s+(\S+)/i', trim($line), $m)) { $delimiter=$m[1]; continue; }
        if (str_starts_with(ltrim($line),'--') || trim($line)==='') { continue; }
        $buffer.=$line;
        if (str_ends_with(rtrim($buffer), $delimiter)) {
            $db->query(substr(rtrim($buffer),0,-strlen($delimiter))); $buffer='';
        }
    }
    if (trim($buffer)!=='') { throw new RuntimeException('SQL sin terminador en '.$file); }
}
function process(array $args, ?string $input=null): void {
    $spec=[0=>$input ? ['file',$input,'r'] : ['pipe','r'], 1=>['pipe','w'], 2=>['pipe','w']];
    $proc=proc_open($args,$spec,$pipes);
    if (!is_resource($proc)) { throw new RuntimeException('No se pudo iniciar herramienta DBA'); }
    if (!$input) { fclose($pipes[0]); }
    $out=stream_get_contents($pipes[1]); fclose($pipes[1]);
    $err=stream_get_contents($pipes[2]); fclose($pipes[2]);
    if (proc_close($proc)!==0) { throw new RuntimeException('Herramienta DBA fallo; revisar localmente. No se imprime SQL con datos.'); }
}
$before=fingerprint($cn,$tables);
$checks=[
 'cotizacion_prestador_distinto'=>"SELECT COUNT(*) FROM cotizaciones c JOIN solicitudes so USING(id_solicitud) JOIN servicios s USING(id_servicio) WHERE c.id_prestador<>s.id_prestador",
 'multiples_cotizaciones'=>"SELECT COUNT(*) FROM (SELECT id_solicitud FROM cotizaciones GROUP BY id_solicitud HAVING COUNT(*)>1) x",
 'roles_invalidos'=>"SELECT COUNT(*) FROM usuarios WHERE bandera NOT IN(1,2,3)",
 'radio_fuera_rango'=>"SELECT COUNT(*) FROM prestadores WHERE radio_cobertura NOT BETWEEN 0 AND 65535",
 'precio_negativo'=>"SELECT COUNT(*) FROM servicios WHERE precio_base<0",
 'presupuesto_negativo'=>"SELECT COUNT(*) FROM solicitudes WHERE presupuesto<0",
 'monto_negativo'=>"SELECT COUNT(*) FROM cotizaciones WHERE monto<0",
 'orden_invalida'=>"SELECT COUNT(*) FROM ordenes WHERE total<0 OR (fecha_finalizacion IS NOT NULL AND (fecha_inicio IS NULL OR fecha_finalizacion<fecha_inicio))",
 'password_vacio'=>"SELECT COUNT(*) FROM usuarios WHERE password=''",
 'perfil_rol_distinto'=>"SELECT COUNT(*) FROM prestadores p JOIN usuarios u USING(id_usuario) WHERE u.bandera<>2",
 'solicitud_rol_distinto'=>"SELECT COUNT(*) FROM solicitudes so JOIN usuarios u ON so.id_cliente=u.id_usuario WHERE u.bandera<>3"
];
$preflight=[];
foreach ($checks as $label=>$query) {
    $preflight[$label]=(int)$cn->query($query)->fetch_row()[0];
    if ($preflight[$label]!==0) { throw new RuntimeException("Precondicion fallida: $label. Sin cambios en origen."); }
}
$fkRows=$cn->query("SELECT TABLE_NAME,COLUMN_NAME,REFERENCED_TABLE_NAME,REFERENCED_COLUMN_NAME FROM information_schema.KEY_COLUMN_USAGE WHERE TABLE_SCHEMA='kindo' AND REFERENCED_TABLE_NAME IS NOT NULL")->fetch_all(MYSQLI_ASSOC);
foreach($fkRows as $fk){
    $q="SELECT COUNT(*) FROM `{$fk['TABLE_NAME']}` c LEFT JOIN `{$fk['REFERENCED_TABLE_NAME']}` p ON c.`{$fk['COLUMN_NAME']}`=p.`{$fk['REFERENCED_COLUMN_NAME']}` WHERE c.`{$fk['COLUMN_NAME']}` IS NOT NULL AND p.`{$fk['REFERENCED_COLUMN_NAME']}` IS NULL";
    $label='huerfanos_'.$fk['TABLE_NAME'].'_'.$fk['COLUMN_NAME'];
    $preflight[$label]=(int)$cn->query($q)->fetch_row()[0];
    if($preflight[$label]) { throw new RuntimeException('Huerfanos detectados: '.$label); }
}
$backupDir=str_replace('\\','/',getenv('USERPROFILE')).'/.codex/backups/'.$target;
if (!mkdir($backupDir,0700,true)) { throw new RuntimeException('No se pudo crear respaldo privado.'); }
$dump='C:/xampp/mysql/bin/mysqldump.exe';
$mysql='C:/xampp/mysql/bin/mysql.exe';
$baseArgs=[$dump,'-u','root','--default-character-set=utf8mb4','--single-transaction','--routines','--triggers','--events','--hex-blob'];
process(array_merge($baseArgs,['--result-file='.$backupDir.'/kindo_original.sql','kindo']));
process(array_merge($baseArgs,['--no-data','--skip-comments','--result-file='.__DIR__.'/00_esquema_original.sql','kindo']));
if(fingerprint($cn,$tables)!==$before) { throw new RuntimeException('Origen cambio durante respaldo; repetir con ventana estable.'); }
$cn->query("CREATE DATABASE `$target` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
process([$mysql,'-u','root','--default-character-set=utf8mb4',$target],$backupDir.'/kindo_original.sql');
$db=new mysqli('localhost','root','',$target); $db->set_charset('utf8mb4');
if(fingerprint($db,$tables)!==$before) { throw new RuntimeException('Copia no coincide con origen'); }
$originalRows=[];
foreach($tables as $t) { $originalRows[$t]=$db->query("SELECT * FROM `$t` ORDER BY 1")->fetch_all(MYSQLI_ASSOC); }
sqlFile($db,__DIR__.'/01_migracion_estructura.sql');
$passwords=$db->query('SELECT id_usuario,password_hash FROM usuarios')->fetch_all(MYSQLI_ASSOC);
$update=$db->prepare('UPDATE usuarios SET password_hash=? WHERE id_usuario=?');
$converted=0;
$db->begin_transaction();
try {
    foreach($passwords as $row) {
        $old=$row['password_hash'];
        if (password_get_info($old)['algoName']!=='unknown') { continue; }
        if (strlen($old)>72) { throw new RuntimeException('Clave mayor de 72 bytes: elegir algoritmo sin truncamiento antes de migrar.'); }
        $hash=password_hash($old,PASSWORD_DEFAULT);
        if (!$hash || !password_verify($old,$hash)) { throw new RuntimeException('Fallo verificando hash'); }
        $id=(int)$row['id_usuario'];$update->bind_param('si',$hash,$id);$update->execute();$converted++;
    }
    $db->commit();
} catch(Throwable $e) { $db->rollback(); throw $e; }
sqlFile($db,__DIR__.'/02_integridad_final.sql');
foreach($tables as $t) {
    $now=$db->query("SELECT * FROM `$t` ORDER BY 1")->fetch_all(MYSQLI_ASSOC);
    $old=$originalRows[$t];
    if($t==='usuarios') {
        foreach($old as $i=>&$r) {
            $stored=$now[$i]['password_hash'];
            $wasHash=password_get_info($r['password'])['algoName']!=='unknown';
            if($wasHash ? $stored!==$r['password'] : !password_verify($r['password'],$stored)) { throw new RuntimeException('Credencial no conservada'); }
            unset($r['password']); unset($now[$i]['password_hash']);
        } unset($r);
    }
    if($t==='cotizaciones') { foreach($old as &$r){unset($r['id_prestador']);}unset($r); }
    if($old!==$now) { throw new RuntimeException('Diferencia de datos inesperada en '.$t); }
}
if(fingerprint($cn,$tables)!==$before) { throw new RuntimeException('Origen cambio durante la ejecucion; copia no apta para promover sin refresco.'); }
process(array_merge($baseArgs,['--no-data','--skip-comments','--result-file='.__DIR__.'/03_esquema_nuevo.sql',$target]));
file_put_contents(__DIR__.'/resultado_migracion.json',json_encode([
    'fecha'=>date(DATE_ATOM),'origen'=>'kindo','destino'=>$target,'version'=>$db->server_info,
    'origen_sin_cambios'=>true,'respaldo_fuera_web'=>$backupDir.'/kindo_original.sql',
    'sha256_respaldo'=>hash_file('sha256',$backupDir.'/kindo_original.sql'),
    'precondiciones'=>$preflight,'filas'=>array_map(fn($x)=>$x['count'],$before),
    'passwords_convertidos_y_verificados'=>$converted,'comparacion_datos'=>'iguales salvo hash y columna redundante eliminada'
],JSON_PRETTY_PRINT|JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES));
echo "Migracion completada en $target. Origen intacto. Hashes convertidos: $converted.\n";
