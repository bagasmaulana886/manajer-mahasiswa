<?php
use Illuminate\Http\Request;
ini_set('display_errors','0');
define('LARAVEL_START',microtime(true));
foreach(['views','cache','sessions'] as $dir){
$path='/tmp/framework/'.$dir;
if(!is_dir($path)) @mkdir($path,0700,true);
}
$_SERVER['HTTPS']='on';$_SERVER['SERVER_PORT']=443;
// Keep /api in the URI even though the function is inside api/.
$_SERVER['SCRIPT_NAME'] = $_SERVER['PHP_SELF'] = '/index.php';
require __DIR__.'/../vendor/autoload.php';
$app=require __DIR__.'/../bootstrap/app.php';
$app->useStoragePath('/tmp');
$secret=$_SERVER['MM_INIT']??$_ENV['MM_INIT']??'';
if(strlen($secret)===64 && hash_equals($secret,$_SERVER['HTTP_X_MM_INIT']??'') && $_SERVER['REQUEST_METHOD']==='POST'){
    $app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();
    try{
        $db=\Illuminate\Support\Facades\DB::connection();
        if(!str_starts_with($db->getDatabaseName(),'manajer_mahasiswa'))exit('wrong database');
        $tls=$db->selectOne("SHOW SESSION STATUS LIKE 'Ssl_cipher'")->Value??'';
        if($db->select("SHOW TABLES"))exit('database not empty');
        $result=\Illuminate\Support\Facades\Artisan::call('migrate',['--force'=>true]);
        echo json_encode([$result,count($db->select('SHOW TABLES')),$tls]);
    }catch(Throwable $e){echo json_encode([get_class($e),$e->getCode(),$e->errorInfo[1]??null]);}
    exit;
}
$app->handleRequest(Request::capture());