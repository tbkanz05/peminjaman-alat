<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$p = App\Models\Peminjaman::where('status_denda', 'menunggu_konfirmasi')->first();
if ($p) {
    try {
        $req = Illuminate\Http\Request::create('/petugas/peminjaman/tolak-denda/' . $p->id, 'POST', ['_token' => csrf_token()]);
        $response = $app->handle($req);
        echo "Response Status: " . $response->getStatusCode() . "\n";
        echo "Response Header Location: " . $response->headers->get('Location') . "\n";
    } catch (\Exception $e) {
        echo "Exception: " . $e->getMessage() . "\n";
    }
}
