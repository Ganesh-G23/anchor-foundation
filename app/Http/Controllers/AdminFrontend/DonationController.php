<?php

namespace App\Http\Controllers\AdminFrontend;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class DonationController extends AdminFrontendController
{
    /** Donation types not used without projects table. */
    private const EXCLUDED_DONATION_TYPE_IDS = [3];

    public function list(Request $request)
    {
        $apiResponse = $this->api->get('/donation/list', $request->query());
        if ($redirect = $this->ensureAuthorized($apiResponse)) {
            return $redirect;
        }

        $data = $this->apiData($apiResponse, 'data', []);
        $donationTypes = $this->donationTypeOptions();

        return view('admin.donation.list', array_merge($this->pageData('Donation', 'donation', 'list'), [
            'rows' => $data['list'] ?? [],
            'pagination' => $data,
            'stack' => $data['stack'] ?? ['total_amount' => 0, 'donation_count' => 0],
            'donationTypes' => $donationTypes,
            'donationTypeLabel' => fn ($typeId) => $this->donationTypeLabel($typeId),
            'filters' => [
                'search' => $request->get('search', ''),
                'order_type' => $request->get('order_type', ''),
            ],
        ]));
    }

    public function view($id)
    {
        $apiResponse = $this->api->get('/donation/get/' . $id);
        if ($redirect = $this->ensureAuthorized($apiResponse)) {
            return $redirect;
        }

        $data = $this->apiData($apiResponse, 'data', []);

        return view('admin.donation.view', array_merge($this->pageData('Donation Information', 'donation', 'list'), [
            'details' => $data,
            'donationTypeLabel' => $this->donationTypeLabel($data['donation_type_id'] ?? 0),
        ]));
    }

    public function create(Request $request)
    {
        $donationTypeId = $request->get('donation_type_id', '');
        if ($donationTypeId === '' && $request->filled('initiative')) {
            $donationTypeId = '2';
        }
        if ($donationTypeId === '' && $request->filled('cause_application')) {
            $donationTypeId = '1';
        }

        $donationId = $request->get('donation_id')
            ?: $request->get('initiative')
            ?: $request->get('cause_application')
            ?: '';

        return view('admin.donation.form', array_merge($this->pageData('Donation', 'donation', 'create'), [
            'details' => (object) [
                'donation_type_id' => $donationTypeId,
                'donation_id' => $donationId,
                'is_anonymous' => 0,
                'donor_name' => $request->get('donor_name', ''),
                'donor_email' => $request->get('donor_email', ''),
                'donor_contact' => $request->get('donor_contact', ''),
                'donor_comment' => '',
                'donation_amount' => '',
            ],
            'formOptionsUrls' => [
                'donationTypes' => url('admin/donation/form-options/donation-types'),
                'causes' => url('admin/donation/form-options/causes'),
                'initiatives' => url('admin/donation/form-options/initiatives'),
                'campaigns' => url('admin/donation/form-options/campaigns'),
            ],
        ]));
    }

    public function formDonationTypes(): JsonResponse
    {
        return response()->json(['success' => true, 'data' => ['list' => array_values($this->donationTypeOptions()->all())]]);
    }

    public function formInitiatives(): JsonResponse
    {
        return $this->formOptionsResponse('/common/initiative-list');
    }

    public function formCauses(): JsonResponse
    {
        return $this->formOptionsResponse('/common/cause-application-list');
    }

    public function formCampaigns(): JsonResponse
    {
        return $this->formOptionsResponse('/additional-donation');
    }

    public function save(Request $request)
    {
        $payload = [
            'donation_type_id' => (int) $request->input('donation_type_id', 0),
            'donation_id' => (int) $request->input('donation_id', 0),
            'is_anonymous' => $request->boolean('is_anonymous') ? 1 : 0,
            'donor_name' => $request->input('donor_name'),
            'donor_email' => $request->input('donor_email'),
            'donor_contact' => $request->input('donor_contact', ''),
            'donor_comment' => $request->input('donor_comment', ''),
            'donation_amount' => (float) $request->input('donation_amount', 0),
        ];

        return $this->jsonFromApi(
            $this->api->post('/donation/add', $payload),
            url('admin/donation/list'),
            'Donation created successfully.'
        );
    }

    protected function donationTypeLabel($typeId): string
    {
        return match ((int) $typeId) {
            1 => 'Cause',
            2 => 'Initiative',
            4 => 'Event Donation',
            5 => 'Donation Campaign',
            default => '—',
        };
    }

    protected function donationTypeOptions()
    {
        return collect($this->fetchApiList('/common/donation-type-list'))
            ->filter(fn ($item) => ! in_array((int) ($item['id'] ?? 0), self::EXCLUDED_DONATION_TYPE_IDS, true))
            ->keyBy(fn ($item) => (string) ($item['id'] ?? ''));
    }

    protected function formOptionsResponse(string $apiPath, array $query = []): JsonResponse
    {
        $apiResponse = $this->api->get($apiPath, $query);
        if ($apiResponse['_unauthorized'] ?? false) {
            return response()->json([
                'success' => false,
                'error' => $apiResponse['error'] ?? 'Session expired. Please login again.',
            ], 401);
        }

        $list = $this->fetchApiList($apiPath, $query);

        return response()->json(['success' => true, 'data' => ['list' => $list]]);
    }

    protected function fetchApiList(string $path, array $query = []): array
    {
        $apiResponse = $this->api->get($path, $query);
        if ($apiResponse['_unauthorized'] ?? false) {
            return [];
        }

        $data = $this->apiData($apiResponse, 'data', []);

        if (isset($data['list']) && is_array($data['list'])) {
            return $data['list'];
        }

        return is_array($data) ? $data : [];
    }
}
