<?php

namespace App\Http\Controllers\AdminNew;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\ContactDetails;
use App\Models\ContactEnquiry;
use App\Exceptions\ApiStatusZeroException;

class ContactUsController extends Controller
{
    function contactSave(Request $request)
    {
        return handleApiRequest(function () use ($request) {
            $request->validate([
                'email' => 'required',
                'mobile' => 'required',
                'address' => 'required',
            ]);

            $id = $request->post('id');
            $credit = new ContactDetails();
            if ($id) {
                $credit = ContactDetails::find($id);
                if (!$credit) {
                    throw new ApiStatusZeroException('Something went wrong! Invalid record.');
                }
            }
            $credit->email = $request->post('email');
            $credit->mobile = $request->post('mobile');
            $credit->address = $request->post('address');
            $credit->save();
            $this->response['msg'] = 'Record saved';
            return response()->json($this->response);
        });
    }

    function contactList(Request $request)
    {
        return handleApiRequest(function () use ($request) {
            $search = $data['search'] = $request->search ?? '';
            $listQuery = ContactEnquiry::orderBy('created_at', 'desc');
            if (trim($search) !== '') {
                $listQuery->where(function ($query) use ($search) {
                    $query
                        ->where('name', 'LIKE', "%{$search}%")
                        ->orWhere('phone', 'LIKE', "%{$search}%")
                        ->orWhere('email', 'LIKE', "%{$search}%");
                });
            }
            $page = $request->page ?? 1;
            $perPage = $request->per_page ?? 50;
            $numRows = $listQuery->count();
            $totalPages = ceil($numRows / $perPage);
            $data['total_pages'] = $totalPages;
            $data['num_row'] = $numRows;
            $list = $listQuery
                ->limit($perPage)
                ->offset(($page - 1) * $perPage)
                ->get();
            $data['list'] = $list;
            $this->response['data'] = $data;
            return response()->json($this->response);
        });
    }

    function contactDetailsList(Request $request)
    {
        return handleApiRequest(function () use ($request) {
            $search = $data['search'] = $request->search ?? '';
            $listQuery = ContactDetails::orderBy('created_at');
            if (trim($search) !== '') {
                $listQuery->where(function ($query) use ($search) {
                    $query
                        ->where('title', 'LIKE', "%{$search}%")
                        ->orWhere('email', 'LIKE', "%{$search}%")
                        ->orWhere('mobile', 'LIKE', "%{$search}%")
                        ->orWhere('address', 'LIKE', "%{$search}%");
                });
            }
            $page = $request->page ?? 1;
            $perPage = $request->per_page ?? 50;
            $numRows = $listQuery->count();
            $totalPages = ceil($numRows / $perPage);
            $data['total_pages'] = $totalPages;
            $data['num_row'] = $numRows;
            $list = $listQuery
                ->limit($perPage)
                ->offset(($page - 1) * $perPage)
                ->get();
            $data['list'] = $list;
            $this->response['data'] = $data;
            return response()->json($this->response);
        });
    }

    function getContactDetails(Request $request, $id)
    {
        return handleApiRequest(function () use ($id) {
            $contact = ContactDetails::find($id);

            if (!$contact) {
                throw new ApiStatusZeroException('Contact details not found!');
            }

            $this->response['data'] = $contact;
            return response()->json($this->response);
        });
    }

    function deleteContact(Request $request, $id)
    {
        return handleApiRequest(function () use ($id) {
            $contact = ContactDetails::find($id);
            if (!$contact) {
                throw new ApiStatusZeroException('Contact details not found!');
            }
            $contact->delete();
            $this->response['msg'] = 'Contact details deleted successfully';
            return response()->json($this->response);
        });
    }

    function getcontactenquiry(Request $request)
    {
        return handleApiRequest(function () use ($request) {
            $id = $request->input('id');
            $pages = ContactEnquiry::where('id', $id)->first();

            if (!$pages) {
                throw new ApiStatusZeroException('ContactEnquiry not found!');
            }

            $this->response['data'] = $pages;
            return response()->json($this->response);
        });
    }
}
