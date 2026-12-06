<?php



namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\Social\StoryService;
use Inertia\Inertia;

class AdminController extends Controller
{
//    public function admin(){
//
//    }

    public function panelView(StoryService $storyService){

        return Inertia::render('admin/DashboardPage', ['story' => $storyService->show()]);

    }



}
