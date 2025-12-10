<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreUsageReportRequest;
use App\Http\Requests\UpdateUsageReportRequest;
use App\Http\Resources\UsageReportResource;
use App\Models\UsageReport;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Storage;

/**
 * @OA\Tag(
 *     name="Usage Reports",
 *     description="Manage usage reports including before/after photos"
 * )
 */
class UsageReportController extends Controller
{
    /**
     * @OA\Get(
     *     path="/api/usage-reports",
     *     tags={"Usage Reports"},
     *     summary="List usage reports",
     *     @OA\Response(response=200, description="List usage reports")
     * )
     */
    public function index(): JsonResponse
    {
        $reports = UsageReport::with('reservation')->latest()->get();

        return response()->json([
            'status' => true,
            'message' => 'List of usage reports',
            'data' => UsageReportResource::collection($reports),
        ]);
    }

    /**
     * @OA\Post(
     *     path="/api/usage-reports",
     *     tags={"Usage Reports"},
     *     summary="Create usage report",
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             required={"reservation_id"},
     *             @OA\Property(property="reservation_id", type="integer", example=5),
     *             @OA\Property(property="before_photo_path", type="string",
     *                 description="Can be base64, uploaded file, or string filename",
     *                 example="data:image/png;base64,iVBORw0KGgo..."
     *             ),
     *             @OA\Property(property="after_photo_path", type="string",
     *                 description="Can be base64, uploaded file, or string filename",
     *                 example="after.jpg"
     *             ),
     *             @OA\Property(property="notes", type="string", example="Room clean and neat"),
     *             @OA\Property(property="status", type="string", example="submitted")
     *         )
     *     ),
     *     @OA\Response(response=201, description="Usage report created successfully")
     * )
     */
    public function store(StoreUsageReportRequest $request): JsonResponse
    {
        $validated = $request->validated();
        if ($request->hasFile('before_photo_path')) {
            $validated['before_photo_path'] = $request->file('before_photo_path')
                ->store('usage_reports', 'public');
        } elseif ($this->isBase64($request->before_photo_path)) {
            $validated['before_photo_path'] = $this->storeBase64Image($request->before_photo_path);
        } else {
            $validated['before_photo_path'] = $request->before_photo_path;
        }

        if ($request->hasFile('after_photo_path')) {
            $validated['after_photo_path'] = $request->file('after_photo_path')
                ->store('usage_reports', 'public');
        } elseif ($this->isBase64($request->after_photo_path)) {
            $validated['after_photo_path'] = $this->storeBase64Image($request->after_photo_path);
        } else {
            $validated['after_photo_path'] = $request->after_photo_path;
        }

        $report = UsageReport::create($validated);

        return response()->json([
            'status' => true,
            'message' => 'Usage report created successfully',
            'data' => new UsageReportResource($report),
        ], 201);
    }

    /**
     * @OA\Get(
     *     path="/api/usage-reports/{id}",
     *     tags={"Usage Reports"},
     *     summary="Show usage report",
     *     @OA\Parameter(name="id", in="path", required=true, @OA\Schema(type="integer")),
     *     @OA\Response(response=200, description="Usage report detail")
     * )
     */
    public function show(UsageReport $usageReport): JsonResponse
    {
        return response()->json([
            'status' => true,
            'message' => 'Usage report detail',
            'data' => new UsageReportResource($usageReport),
        ]);
    }

    /**
     * @OA\Put(
     *     path="/api/usage-reports/{id}",
     *     tags={"Usage Reports"},
     *     summary="Update usage report",
     *     @OA\Parameter(name="id", in="path", required=true),
     *     @OA\RequestBody(
     *         @OA\JsonContent(
     *             @OA\Property(property="after_photo_path", type="string",
     *                 description="Can be base64, uploaded file, or string filename"),
     *             @OA\Property(property="notes", type="string"),
     *             @OA\Property(property="status", type="string", example="reviewed")
     *         )
     *     ),
     *     @OA\Response(response=200, description="Usage report updated")
     * )
     */
    public function update(UpdateUsageReportRequest $request, UsageReport $usageReport): JsonResponse
    {
        $validated = $request->validated();
        if ($request->hasFile('after_photo_path')) {
            Storage::disk('public')->delete($usageReport->after_photo_path);
            $validated['after_photo_path'] = $request->file('after_photo_path')
                ->store('usage_reports', 'public');
        } elseif ($this->isBase64($request->after_photo_path)) {
            Storage::disk('public')->delete($usageReport->after_photo_path);
            $validated['after_photo_path'] = $this->storeBase64Image($request->after_photo_path);
        } elseif ($request->after_photo_path) {
            $validated['after_photo_path'] = $request->after_photo_path;
        }

        $usageReport->update($validated);

        return response()->json([
            'status' => true,
            'message' => 'Usage report updated successfully',
            'data' => new UsageReportResource($usageReport),
        ]);
    }

    /**
     * @OA\Delete(
     *     path="/api/usage-reports/{id}",
     *     tags={"Usage Reports"},
     *     summary="Delete usage report",
     *     @OA\Parameter(name="id", in="path", required=true),
     *     @OA\Response(response=200, description="Usage report deleted")
     * )
     */
    public function destroy(UsageReport $usageReport): JsonResponse
    {
        Storage::disk('public')->delete($usageReport->before_photo_path);
        Storage::disk('public')->delete($usageReport->after_photo_path);

        $usageReport->delete();

        return response()->json([
            'status' => true,
            'message' => 'Usage report deleted successfully',
        ]);
    }

    private function isBase64($data): bool
    {
        return $data && is_string($data) && str_starts_with($data, 'data:image');
    }

    private function storeBase64Image(string $base64Image): string
    {
        $imageData = explode(',', $base64Image);
        $decoded = base64_decode($imageData[1]);
        $fileName = 'usage_reports/' . uniqid('report_') . '.png';
        Storage::disk('public')->put($fileName, $decoded);
        return $fileName;
    }
}
