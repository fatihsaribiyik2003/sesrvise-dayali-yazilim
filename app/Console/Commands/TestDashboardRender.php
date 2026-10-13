<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Http\Request;
use App\Models\User;

class TestDashboardRender extends Command
{
    protected $signature = 'test:dashboard';
    protected $description = 'Test the dashboard render';

    public function handle()
    {
        $user = User::find(2); // The log showed userId: 2
        auth()->login($user);
        $request = Request::create('/admin/dashboard', 'GET');
        $response = app()->handle($request);
        
        file_put_contents('scratch_output.html', $response->getContent());
        $this->info('Done! Status: ' . $response->getStatusCode());
    }
}
