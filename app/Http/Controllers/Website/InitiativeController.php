<?php

namespace App\Http\Controllers\Website;

class InitiativeController extends BaseWebsiteController
{
    public function index(string $type = 'current')
    {
        $type = $type === 'past' ? 'past' : 'current';
        $config = $type === 'current'
            ? [
                'heroTitle' => 'Current Initiatives',
                'badgeLabel' => 'Making A Difference',
                'sectionTitle' => 'Our Initiatives',
                'sectionDescription' => 'Through targeted initiatives, we address specific challenges and create meaningful change in the communities we serve.',
                'emptyMessage' => 'No current initiatives available at the moment.',
                'listKey' => 'currentProjects',
                'listKeyAlt' => 'current_projects',
                'progressDefault' => 75,
            ]
            : [
                'heroTitle' => 'Past Initiatives',
                'badgeLabel' => 'Completed Impact',
                'sectionTitle' => 'Past Initiatives',
                'sectionDescription' => 'Explore our completed initiatives that created lasting change in the communities we serve.',
                'emptyMessage' => 'No past initiatives available at the moment.',
                'listKey' => 'pastProjects',
                'listKeyAlt' => 'past_projects',
                'progressDefault' => 100,
            ];

        $data = $this->dataOrEmpty($this->api->get('ourinitiatives'));
        $initiatives = $data[$config['listKey']] ?? $data[$config['listKeyAlt']] ?? [];

        return view('website.initiatives', [
            'pageTitle' => $config['heroTitle'],
            'navActive' => 'initiatives',
            'footerClass' => 'inner-footer',
            'config' => $config,
            'type' => $type,
            'initiatives' => is_array($initiatives) ? $initiatives : [],
        ]);
    }

    public function show(string $slug)
    {
        $data = $this->requireData($this->api->get('ourinitiatives/' . $slug), 'our_initiative');
        $initiative = $data['our_initiative'];
        $current = $data['current_projects'] ?? $data['currentProjects'] ?? [];
        $past = $data['past_projects'] ?? $data['pastProjects'] ?? [];
        $relatedProjects = array_merge(
            is_array($current) ? $current : [],
            is_array($past) ? $past : []
        );

        $collected = $initiative['donations_collected'] ?? $initiative['donation_collected'] ?? $initiative['raised_amount'] ?? $initiative['total_donation'] ?? 0;
        $utilized = $initiative['donations_utilized'] ?? $initiative['donation_utilized'] ?? $initiative['utilized_amount'] ?? 0;
        $inHand = $initiative['amount_in_hand'] ?? $initiative['amountInHand'] ?? (is_numeric($collected) && is_numeric($utilized) ? $collected - $utilized : 0);

        return view('website.initiative-details', [
            'pageTitle' => $initiative['title'] ?? 'Initiative Details',
            'navActive' => 'initiatives',
            'footerClass' => 'inner-footer',
            'initiative' => $initiative,
            'relatedProjects' => $relatedProjects,
            'collected' => $collected,
            'utilized' => $utilized,
            'inHand' => $inHand,
            'supporters' => $initiative['supporters_count'] ?? $initiative['supporters'] ?? 0,
        ]);
    }
}
