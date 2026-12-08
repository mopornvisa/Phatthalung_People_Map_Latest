<?php
namespace App\Console\Commands;
use Illuminate\Console\Command;
use App\Support\HealthExportSpool as Spool;
use App\Http\Controllers\HealthController;

class HealthExportWorker extends Command
{
    protected $signature='health:export-worker';
    protected $description='Process private Health Excel export jobs';
    public function handle(): int
    {
        umask(0077);
        set_time_limit(0);
        $root=Spool::root();
        if (!is_dir($root)) mkdir($root,0700,true);
        $lock=fopen($root.'/worker.lock','c');
        if (!$lock || !flock($lock,LOCK_EX|LOCK_NB)) { $this->error('Worker already running or lock unavailable'); return 1; }
        $this->info('Health export worker ready');
        while (true) {
            foreach (glob($root.'/*',GLOB_ONLYDIR) ?: [] as $dir) {
                $id=basename($dir); $state=Spool::read($id);
                if (!$state) continue;
                if (time()-$state['updated']>86400) {
                    foreach (glob($dir.'/*') ?: [] as $file) if (is_file($file)) unlink($file);
                    rmdir($dir); continue;
                }
                if ($state['status']==='running') {
                    $state['status']='failed'; $state['stage']='failed';
                    if (is_file($dir.'/health.xlsx')) unlink($dir.'/health.xlsx');
                    Spool::write($id,$state); continue;
                }
                if ($state['status']!=='queued') continue;
                $state['status']='running'; $state['stage']='summary'; Spool::write($id,$state);
                try {
                    app(HealthController::class)->runExportFile($state['filters'],$dir.'/health.xlsx',function($stage,$processed,$total,$written) use($id,&$state){
                        $state=array_replace($state,compact('stage','processed','total','written')); Spool::write($id,$state);
                    });
                    $state['status']='done'; $state['stage']='done';
                } catch (\Throwable $e) {
                    $state['status']='failed'; $state['stage']='failed';
                    $this->error('Export failed: '.get_class($e));
                    \Illuminate\Support\Facades\Log::warning('Health background export failed',['type'=>get_class($e),'stage'=>$state['stage'],'processed'=>$state['processed']]);
                }
                unset($state['filters']); Spool::write($id,$state);
            }
            sleep(2);
        }
    }
}
