<?php

namespace App\Http\Controllers\Api\HrCore;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\HrCore\DocumentRequest;
use App\Models\EmployeeDocument;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class DocumentController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = EmployeeDocument::with(['employee', 'documentType', 'verifier']);

        if ($request->has('employee_id')) {
            $query->where('employee_id', $request->get('employee_id'));
        }
        if ($request->has('document_type_id')) {
            $query->where('document_type_id', $request->get('document_type_id'));
        }
        if ($request->has('verification_status')) {
            $query->where('verification_status', $request->get('verification_status'));
        }

        $documents = $query->orderBy('created_at', 'desc')->paginate(20);

        return response()->json([
            'success' => true,
            'data' => $documents->items(),
            'meta' => [
                'current_page' => $documents->currentPage(),
                'last_page' => $documents->lastPage(),
                'per_page' => $documents->perPage(),
                'total' => $documents->total(),
            ],
        ]);
    }

    public function show(string $id): JsonResponse
    {
        $document = EmployeeDocument::with(['employee', 'documentType', 'verifier'])
            ->findOrFail($id);

        return response()->json([
            'success' => true,
            'data' => $document,
        ]);
    }

    public function store(DocumentRequest $request): JsonResponse
    {
        $data = $request->validated();
        $data['created_by'] = $request->user()->id;

        if ($request->hasFile('file')) {
            $file = $request->file('file');
            $path = $file->store('documents', 'local');
            $data['file_path'] = $path;
            $data['file_size'] = $file->getSize();
            $data['mime_type'] = $file->getMimeType();
        }

        $document = EmployeeDocument::create($data);

        return response()->json([
            'success' => true,
            'data' => $document->load(['employee', 'documentType']),
            'message' => 'Document uploaded successfully',
        ], 201);
    }

    public function download(string $id): JsonResponse
    {
        $document = EmployeeDocument::findOrFail($id);

        if (!$document->file_path || !Storage::disk('local')->exists($document->file_path)) {
            return response()->json(['success' => false, 'message' => 'File not found'], 404);
        }

        return Storage::disk('local')->download(
            $document->file_path,
            $document->document_name,
            ['Content-Type' => $document->mime_type ?? 'application/octet-stream']
        );
    }

    public function verify(Request $request, string $id): JsonResponse
    {
        $document = EmployeeDocument::findOrFail($id);
        $document->update([
            'verification_status' => 'verified',
            'verified_by' => $request->user()->id,
            'verified_at' => now(),
        ]);

        return response()->json([
            'success' => true,
            'data' => $document,
            'message' => 'Document verified successfully',
        ]);
    }

    public function reject(Request $request, string $id): JsonResponse
    {
        $document = EmployeeDocument::findOrFail($id);
        $document->update([
            'verification_status' => 'rejected',
            'notes' => $request->get('reason', 'Document rejected'),
        ]);

        return response()->json([
            'success' => true,
            'data' => $document,
            'message' => 'Document rejected',
        ]);
    }

    public function destroy(Request $request, string $id): JsonResponse
    {
        $document = EmployeeDocument::findOrFail($id);
        $document->delete();

        return response()->json([
            'success' => true,
            'message' => 'Document deleted successfully',
        ]);
    }
}