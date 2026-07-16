<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\ReportService;
use App\Models\Ticket;
use App\Models\Article;
use App\Models\ArticleNote;
use App\Models\Attachment;
use App\Models\MailQueue;
use App\Models\User;
use Auth;
use DB;

class ReportsController extends Controller
{
    //
    public function index(Request $request, ReportService $reportService)
    {
        $reports = $reportService->tickets($request->all());

        $owners = User::orderBy('name')->get();

        return view('report.index', compact('reports', 'owners'));
    }
}
