<?php



namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\Stories\AdminStoryService;
use Inertia\Inertia;

class AdminController extends Controller
{
//    public function admin(){
//
//    }

    public function panelView(AdminStoryService $storyService){
        return Inertia::render('admin/DashboardPage', ['stories' => $storyService->all()]);

    }



}
