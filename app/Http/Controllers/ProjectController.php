<?php

namespace App\Http\Controllers;

use App\Form\ProjectForm;
use App\Models\Project;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Str;
use Kris\LaravelFormBuilder\FormBuilder;

class ProjectController extends Controller
{
    public function index(): Factory|View
    {
        $projects = Project::all();

        return view('projects.index', compact('projects'));
    }

    public function create(FormBuilder $formBuilder): Factory|View
    {
        $form = $formBuilder->create(ProjectForm::class, [
            'method' => 'POST',
            'url' => route('projects.store'),
        ]);

        return view('projects.create', compact('form'));
    }

    public function store(Request $request): RedirectResponse
    {
        $title = $request->input('title');

        $project = new Project;
        $project->fill($request->all());
        $project->fill(['slug' => Str::slug($title)]);
        $project->save();

        return redirect()->route('projects.index');
    }

    public function show(Project $project): Factory|View
    {
        return view('projects.show', compact('project'));
    }

    public function edit(Project $project)
    {
        //
    }

    public function update(Request $request, Project $project)
    {
        //
    }

    public function destroy(Project $project)
    {
        //
    }
}
