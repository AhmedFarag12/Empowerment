<?php

namespace App\Http\Controllers\AdminPanel;

use App\Http\Controllers\Controller;
use App\Http\Requests\AdminPanel\PageRequest;
use App\Models\Page;


class PageController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:view pages')->only('index');
        $this->middleware('permission:update pages')->only('edit', 'update');
    }

    public function index()
    {
        $pages = Page::all();
        return view('AdminPanel.pages.index', get_defined_vars());
    }

    public function edit(Page $page)
    {
        return view('AdminPanel.pages.edit', get_defined_vars());
    }


    public function update(PageRequest $request, Page $page)
    {
        $page->update($request->validated());
        return redirect()->route('pages.index')->with('success', __('lang.updated'));
    }
}
