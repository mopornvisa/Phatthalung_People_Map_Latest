<?php
namespace App\Support;

class HealthExportSpool
{
    public static function root(): string { return storage_path('app/private/health-exports'); }
    public static function path(string $id): string {
        if (!preg_match('/^[a-f0-9]{32}$/D',$id)) throw new \InvalidArgumentException('Invalid job ID');
        return self::root().'/'.$id;
    }
    public static function create(string $owner,array $filters): string {
        $root=self::root();
        if (!is_dir($root) && !mkdir($root,0700,true) && !is_dir($root)) throw new \RuntimeException('Cannot create export directory');
        $id=bin2hex(random_bytes(16));
        if (!mkdir(self::path($id),0700)) throw new \RuntimeException('Cannot create job');
        self::write($id,['owner'=>$owner,'filters'=>$filters,'status'=>'queued','stage'=>'queued','processed'=>0,'total'=>0,'written'=>0]);
        return $id;
    }
    public static function read(string $id): ?array {
        if (!preg_match('/^[a-f0-9]{32}$/D',$id)) return null;
        $file=self::path($id).'/state.json';
        if (!is_file($file)) return null;
        return json_decode(file_get_contents($file),true) ?: null;
    }
    public static function write(string $id,array $state): void {
        $state['updated']=time();
        $path=self::path($id).'/state.json';
        if (file_put_contents($path.'.tmp',json_encode($state,JSON_THROW_ON_ERROR|JSON_UNESCAPED_UNICODE))===false || !rename($path.'.tmp',$path)) throw new \RuntimeException('Cannot save export status');
        chmod($path,0600);
    }
}
