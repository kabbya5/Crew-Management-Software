<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DocumentRequired;
use App\Models\DocumentRequiredRank;
use App\Models\DocumentRequiredType;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DocumentRequiredController extends Controller
{
    public function index(Request $request)
    {
        $documents = DocumentRequired::orderBy('profile_code')->paginate(10);
        return view('admin.document_required.index', compact('documents', 'request'));
    }

    public function create()
    {
        return view('admin.document_required.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'profile_code' => [
                'required',
                'string',
                'max:10',
                'unique:document_requireds,profile_code',
            ],

            'profile_name' => [
                'required',
                'string',
                'max:255',
            ],

            'rank_id' => [
                'required',
                'array',
                'min:1',
            ],

            'rank_id.*' => [
                'required',
                'integer',
                'distinct',
                'exists:ranks,id',
            ],

        ]);

        $document = DocumentRequired::create([
            'profile_code' => $request->profile_code,
            'profile_name' => $request->profile_name,
        ]);

        foreach ($request->rank_id as $rank) {
            $rank = DocumentRequiredRank::create([
                'rank_id' => $rank,
                'document_required_id' => $document->id,
            ]);
        }

        foreach ($request->document_type as $type) {
            $rank = DocumentRequiredType::create([
                'document_name' => $type,
                'document_type' => 'document',
                'document_required_id' => $document->id,
            ]);
        }

        foreach ($request->course as $item) {
            $rank = DocumentRequiredType::create([
                'document_name' => $item,
                'document_type' => 'course',
                'document_required_id' => $document->id,
            ]);
        }

        return redirect()->route('admin.document.required.index')->with('success', 'Document Required has been update successfully');
    }

    public function edit(DocumentRequired $document)
    {
        return view('admin.document_required.edit', compact('document'));
    }

    public function update(Request $request, DocumentRequired $document)
    {
        $validated = $request->validate([
            'profile_code' => [
                'required',
                'string',
                'max:10',
                'unique:document_requireds,profile_code,' . $document->id,
            ],

            'profile_name' => ['required', 'string', 'max:255'],

            'rank_id' => ['required', 'array', 'min:1'],
            'rank_id.*' => [
                'required',
                'integer',
                'distinct',
                'exists:ranks,id',
            ],
        ]);

        DB::transaction(function () use ($validated, $document, $request) {

            $document->update([
                'profile_code' => $validated['profile_code'],
                'profile_name' => $validated['profile_name'],
            ]);

            // Update ranks
            $document->documentRanks()->delete();

            foreach ($validated['rank_id'] as $rankId) {
                $document->documentRanks()->create([
                    'rank_id' => $rankId,
                ]);
            }

            // Update documents and courses
            $document->documentTypes()->delete();

            foreach ($request->document_type as $type) {
                $document->documentTypes()->create([
                    'document_name' => $type,
                    'document_type' => 'document',
                ]);
            }

            foreach ($request->course as $course) {
                $document->documentTypes()->create([
                    'document_name' => $course,
                    'document_type' => 'course',
                ]);
            }
        });

        return redirect()
            ->route('admin.document.required.index')
            ->with('success', 'Document Required Profile updated successfully.');
    }
}
