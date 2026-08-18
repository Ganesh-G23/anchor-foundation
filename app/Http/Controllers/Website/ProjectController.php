<?php

namespace App\Http\Controllers\Website;

class ProjectController extends BaseWebsiteController
{
    public function index(string $type = 'current')
    {
        $type = $type === 'past' ? 'past' : 'current';
        $config = $type === 'current'
            ? [
                'heroTitle' => 'Current Projects',
                'badgeLabel' => 'Ongoing Initiatives',
                'sectionTitle' => 'Current Projects',
                'sectionDescription' => 'Explore our active initiatives that are creating impact in communities right now.',
                'emptyMessage' => 'No current projects available at the moment.',
                'listKey' => 'currentProjects',
                'listKeyAlt' => 'current_projects',
                'defaultStatus' => 'Ongoing',
            ]
            : [
                'heroTitle' => 'Past Projects',
                'badgeLabel' => 'Completed Initiatives',
                'sectionTitle' => 'Past Projects',
                'sectionDescription' => 'Explore our successfully completed initiatives that created a lasting impact in communities.',
                'emptyMessage' => 'No past projects available at the moment.',
                'listKey' => 'pastProjects',
                'listKeyAlt' => 'past_projects',
                'defaultStatus' => 'Completed',
            ];

        $data = $this->dataOrEmpty($this->api->get('projects'));
        $projects = $data[$config['listKey']] ?? $data[$config['listKeyAlt']] ?? [];

        return view('website.projects', [
            'pageTitle' => $config['heroTitle'],
            'navActive' => 'project',
            'footerClass' => 'inner-footer',
            'config' => $config,
            'type' => $type,
            'projects' => is_array($projects) ? $projects : [],
        ]);
    }

    public function show(string $slug)
    {
        $data = $this->requireData($this->api->get('projects/' . $slug), 'project');
        $project = $data['project'];

        return view('website.project-details', [
            'pageTitle' => $project['title'] ?? 'Project Details',
            'navActive' => 'project',
            'footerClass' => 'inner-footer',
            'project' => $project,
            'beforeImages' => website_normalize_images($project['before_project_images_path'] ?? []),
            'afterImages' => website_normalize_images($project['after_project_images_path'] ?? []),
        ]);
    }
}
