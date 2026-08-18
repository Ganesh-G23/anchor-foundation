<?php

use App\Models\Donation;
use App\Models\DonationUtilization;
use App\Models\InitiativeDonation;
use App\Models\Orders;
use App\Models\Impact;
use Carbon\Carbon;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\Laravel\Facades\Image;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;
use Mccarlosen\LaravelMpdf\Facades\LaravelMpdf as Pdf;

function formatErrors($errors = [])
{
    $error_array = [];

    if (count($errors) > 0) {
        foreach ($errors as $k => $v) {
            $error_array[$k] = $v[0];
        }
    }

    return $error_array;
}

function createSlug($table_name = '', $name = '', $id = '')
{
    $count = 0;
    $name = Str::slug($name);
    $slug_name = $name; // Create temp name
    while (true) {
        $result = DB::table($table_name)
            ->select('id')
            ->when($id, function ($q) use ($id) {
                $q->where('id', '!=', $id);
            })
            ->where('slug', $slug_name)
            ->count();

        if ($result == 0) {
            break;
        }

        $slug_name = $name . '-' . ++$count;
    }
    return $slug_name; // Return temp name
}

function generateUniqueId($table = '', $column = '', $length = 10, $numericOnly = false, $prefix = '')
{
    if ($column && $table) {
        if ($numericOnly) {
            $uniqueId = str_pad(mt_rand(0, pow(10, $length) - 1), $length, '0', STR_PAD_LEFT);
        } else {
            $uniqueId = Str::random($length);
        }

        if ($prefix) {
            $uniqueId = $prefix . $uniqueId;
        }

        while (DB::table($table)->where($column, $uniqueId)->exists()) {
            if ($numericOnly) {
                $uniqueId = str_pad(mt_rand(0, pow(10, $length) - 1), $length, '0', STR_PAD_LEFT);
            } else {
                $uniqueId = Str::random($length);
            }

            if ($prefix) {
                $uniqueId = $prefix . $uniqueId;
            }
        }

        return $uniqueId;
    }

    throw new Exception('Column and table name are required.');
}

function custom_encrypt($str)
{
    $key = env('APP_KEY');
    $iv = substr(hash('sha256', $key), 0, 16);
    $output = openssl_encrypt($str, 'AES-256-CBC', $key, 0, $iv);
    return base64_encode($output);
}

function custom_decrypt($str)
{
    $key = env('APP_KEY');
    $iv = substr(hash('sha256', $key), 0, 16);
    $output = openssl_decrypt(base64_decode($str), 'AES-256-CBC', $key, 0, $iv);
    return $output;
}

// function moveImage($fromDirectory, $toDirectory, $file)
// {
//     // Construct full file paths
//     $sourceFile = $fromDirectory . '/' . $file;
//     $targetFile = $toDirectory . '/' . $file;

//     if (Storage::disk('public')->exists($targetFile)) {
//         return ['success' => true, 'data' => ['filename' => $file]];
//     }

//     if (!Storage::disk('public')->exists($toDirectory)) {
//         Storage::disk('public')->makeDirectory($toDirectory);
//     }

//     if (Storage::disk('public')->exists($sourceFile)) {
//         Storage::disk('public')->move($sourceFile, $targetFile);

//         return ['success' => true, 'data' => ['filename' => $file]];
//     }

//     return ['success' => false, 'error' => 'Upload a valid file'];
// }

function replacePlaceholders($text, array $data): string
{
    foreach ($data as $key => $value) {
        $text = str_replace('%%' . $key . '%%', $value, $text);
    }
    return $text;
}

function generateOrderNumber()
{
    $today = Carbon::today()->format('Ymd');

    $lastOrder = Orders::where('order_number', 'like', $today . '%')
        ->lockForUpdate()
        ->orderBy('order_number', 'desc')
        ->first();

    if (!$lastOrder) {
        return $today . '00001';
    }

    $lastSeries = (int) substr($lastOrder->order_number, 8);
    $nextSeries = $lastSeries + 1;

    return $today . str_pad($nextSeries, 5, '0', STR_PAD_LEFT);
}

function generateDonationNumber($causeApplicationId)
{
    $prefix = $causeApplicationId . '-';

    $lastDonation = Donation::where('cause_application_id', $causeApplicationId)
        ->where('donation_number', 'like', $prefix . '%')
        ->lockForUpdate()
        ->orderBy('donation_number', 'desc')
        ->first();

    if (!$lastDonation) {
        return $prefix . '00001';
    }

    $lastSeries = (int) substr($lastDonation->donation_number, strlen($prefix));
    $nextSeries = $lastSeries + 1;

    return $prefix . str_pad($nextSeries, 5, '0', STR_PAD_LEFT);
}

function generateInitiativeDonationNumber($initiativeId)
{
    $prefix = $initiativeId . '-';

    $lastDonation = InitiativeDonation::where('initiative_id', $initiativeId)
        ->where('donation_number', 'like', $prefix . '%')
        ->lockForUpdate()
        ->orderBy('donation_number', 'desc')
        ->first();

    if (!$lastDonation) {
        return $prefix . '00001';
    }

    $lastSeries = (int) substr($lastDonation->donation_number, strlen($prefix));
    $nextSeries = $lastSeries + 1;

    return $prefix . str_pad($nextSeries, 5, '0', STR_PAD_LEFT);
}

function generateUnifiedDonationNumber($donationType, $donationId)
{
    $prefix = 'CU-DR-';

    // $lastDonation = Donation::orderBy('id', 'desc')
    //     // ->where('donation_type_id', $donationType)
    //     // ->where('donation_id', $donationId)
    //     ->where('donation_number', 'like', $prefix . '%')
    //     ->first();

    $lastDonation = Donation::orderBy('id', 'desc')->first();

    if (!$lastDonation) {
        return $prefix . '000001';
    }

    $lastSeries = (int) substr($lastDonation->donation_number, strlen($prefix));
    $nextSeries = $lastSeries + 1;

    return $prefix . str_pad($nextSeries, 6, '0', STR_PAD_LEFT);
}

function generateProjectUid()
{
    $prefix = 'P-';

    // Get all projects with UID starting with P-
    $projects = \App\Models\Project::where('uid', 'like', $prefix . '%')
        ->lockForUpdate()
        ->pluck('uid')
        ->toArray();

    if (empty($projects)) {
        return $prefix . '000001';
    }

    // Extract numeric parts and find the maximum
    $maxNumber = 0;
    foreach ($projects as $uid) {
        $number = (int) substr($uid, 2);
        if ($number > $maxNumber) {
            $maxNumber = $number;
        }
    }

    $nextNumber = $maxNumber + 1;
    return $prefix . str_pad($nextNumber, 6, '0', STR_PAD_LEFT);
}

function generateInitiativeUid()
{
    $prefix = 'I-';

    // Get all initiatives with UID starting with I-
    $initiatives = \App\Models\OurInitiative::where('uid', 'like', $prefix . '%')
        ->lockForUpdate()
        ->pluck('uid')
        ->toArray();

    if (empty($initiatives)) {
        return $prefix . '000001';
    }

    // Extract numeric parts and find the maximum
    $maxNumber = 0;
    foreach ($initiatives as $uid) {
        $number = (int) substr($uid, 2);
        if ($number > $maxNumber) {
            $maxNumber = $number;
        }
    }

    $nextNumber = $maxNumber + 1;
    return $prefix . str_pad($nextNumber, 6, '0', STR_PAD_LEFT);
}

function generateCauseApplicationUid()
{
    $prefix = 'C-';

    // Get all cause applications with UID starting with C-
    $causeApplications = \App\Models\CauseApplication::where('uid', 'like', $prefix . '%')
        ->lockForUpdate()
        ->pluck('uid')
        ->toArray();

    if (empty($causeApplications)) {
        return $prefix . '000001';
    }

    // Extract numeric parts and find the maximum
    $maxNumber = 0;
    foreach ($causeApplications as $uid) {
        $number = (int) substr($uid, 2);
        if ($number > $maxNumber) {
            $maxNumber = $number;
        }
    }

    $nextNumber = $maxNumber + 1;
    return $prefix . str_pad($nextNumber, 6, '0', STR_PAD_LEFT);
}

function generateEntityUid()
{
    $prefix = 'E-';

    // Get all cause applications with UID starting with C-
    $entityRegistrations = \App\Models\EntityRegistration::where('uid', 'like', $prefix . '%')
        ->lockForUpdate()
        ->pluck('uid')
        ->toArray();

    if (empty($entityRegistrations)) {
        return $prefix . '000001';
    }

    // Extract numeric parts and find the maximum
    $maxNumber = 0;
    foreach ($entityRegistrations as $uid) {
        $number = (int) substr($uid, 2);
        if ($number > $maxNumber) {
            $maxNumber = $number;
        }
    }

    $nextNumber = $maxNumber + 1;
    return $prefix . str_pad($nextNumber, 6, '0', STR_PAD_LEFT);
}

function extractQrCodeFromImage($imagePath, $outputPath = null)
{
    try {
        // Check if input is a URL
        $isUrl = filter_var($imagePath, FILTER_VALIDATE_URL) !== false;

        // For local files, validate file exists
        if (!$isUrl && !file_exists($imagePath)) {
            return null;
        }

        // Load the image using Intervention Image
        // For URLs, we may need to fetch the content first
        if ($isUrl) {
            // Try to read directly from URL first
            try {
                $image = Image::read($imagePath);
            } catch (\Exception $e) {
                // If direct URL read fails, try fetching content first
                $imageContent = @file_get_contents($imagePath);
                if ($imageContent === false) {
                    throw new \Exception('Failed to fetch image from URL: ' . $imagePath);
                }
                $image = Image::read($imageContent);
            }
        } else {
            // For local files, read directly
            $image = Image::read($imagePath);
        }

        // Get image dimensions
        $width = $image->width();
        $height = $image->height();

        // Calculate crop dimensions based on typical UPI QR code layout:
        // - Top section (logos): ~20% of height
        // - Middle section (QR code): ~60% of height
        // - Bottom section (text): ~20% of height
        // QR code is typically square and centered horizontally

        $topMargin = (int) ($height * 0.4); // Skip top 20% (logos)
        $cropHeight = (int) ($height * 0.235); // Extract middle 60% (QR code area)

        // Calculate horizontal crop (center the QR code)
        // QR code is typically square, so use the smaller dimension
        $cropWidth = min($cropHeight, $width * 0.8); // Use 80% of width or crop height, whichever is smaller
        $leftMargin = (int) (($width - $cropWidth) / 2); // Center horizontally

        // Ensure crop dimensions don't exceed image bounds
        $cropWidth = min($cropWidth, $width - $leftMargin);
        $cropHeight = min($cropHeight, $height - $topMargin);

        // Crop the image to extract QR code
        $image->crop((int) $cropWidth, (int) $cropHeight, $leftMargin, $topMargin);

        // Generate output path if not provided
        if ($outputPath === null) {
            if ($isUrl) {
                // For URLs, save to storage/app/public/uploads/causes_qr with a hash-based filename
                $hash = md5($imagePath);
                $filename = $hash . '_qrcode.png';
                $storagePath = 'uploads/causes_qr/' . $filename;
            } else {
                // For local files, use same directory with _qrcode suffix
                $pathInfo = pathinfo($imagePath);
                $savePath = $pathInfo['dirname'] . '/' . $pathInfo['filename'] . '_qrcode.' . ($pathInfo['extension'] ?? 'png');
                $outputPath = $pathInfo['filename'] . '_qrcode.' . ($pathInfo['extension'] ?? 'png');
            }
        } else {
            // If outputPath is provided and it's a URL case
            if ($isUrl) {
                $filename = basename($outputPath);
                $storagePath = 'uploads/causes_qr/' . $filename;
            } else {
                $savePath = $outputPath;
            }
        }

        // For URLs, use Laravel Storage facade which handles permissions better
        if ($isUrl) {
            $directory = 'uploads/causes_qr';

            // Create directory if it doesn't exist
            if (!Storage::disk('public')->exists($directory)) {
                Storage::disk('public')->makeDirectory($directory);
            }

            // Save to temporary file first (guaranteed to be writable)
            $tempFile = tempnam(sys_get_temp_dir(), 'qrcode_');
            $image->save($tempFile);

            // Use Storage to put the file (handles permissions automatically)
            Storage::disk('public')->put($storagePath, file_get_contents($tempFile));

            // Clean up temporary file
            @unlink($tempFile);

            // Return just the filename (model will prepend 'uploads/causes_qr/')
            return $filename;
        } else {
            // For local files, save directly (original behavior)
            // Ensure the final output directory exists and is writable
            $finalOutputDir = dirname($savePath);
            if (!is_dir($finalOutputDir)) {
                if (!@mkdir($finalOutputDir, 0755, true)) {
                    throw new \Exception('Failed to create directory: ' . $finalOutputDir);
                }
            }

            // Check if directory is writable
            if (!is_writable($finalOutputDir)) {
                // Try to make it writable
                @chmod($finalOutputDir, 0755);
                if (!is_writable($finalOutputDir)) {
                    throw new \Exception('Directory is not writable: ' . $finalOutputDir . '. Please check directory permissions.');
                }
            }

            // Save the cropped image
            $image->save($savePath);

            // Return the output file path
            return $outputPath;
        }
    } catch (\Exception $e) {
        // Log the error for debugging
        if (function_exists('logger')) {
            logger()->error('extractQrCodeFromImage error: ' . $e->getMessage(), [
                'imagePath' => $imagePath,
                'exception' => get_class($e),
                'trace' => $e->getTraceAsString(),
            ]);
        }
        // Return null on any error
        return null;
    }
}

function moveImage($fromDirectory, $toDirectory, $file, $compress = false, $thumbnail = false, $thumbnailWidth = 300, $thumbnailHeight = 300)
{
    $sourceFile = $fromDirectory . '/' . $file;
    $targetFile = $toDirectory . '/' . $file;
    if (Storage::disk('public')->exists($targetFile)) {
        return ['success' => true, 'data' => ['filename' => $file]];
    }

    if (Storage::disk('public')->exists($sourceFile)) {
        Storage::disk('public')->move($sourceFile, $targetFile);

        $extension = strtolower(pathinfo($file, PATHINFO_EXTENSION));
        $imageExtensions = ['jpg', 'jpeg', 'png', 'gif', 'webp'];

        if (in_array($extension, $imageExtensions)) {
            if ($compress) {
                compressImage($targetFile);
            }

            if ($thumbnail) {
                resizeImage($targetFile, $toDirectory . '/thumbnail', $thumbnailWidth, $thumbnailHeight);
            }
        }

        // $docExtensions = ['pdf', 'doc', 'docx'];
        // if (in_array($extension, $docExtensions)) {
        //     return ['success' => true, 'data' => ['filename' => $file]];
        // }

        return ['success' => true, 'data' => ['filename' => $file]];
    }

    return ['success' => false, 'error' => 'Upload a valid file'];
}

function compressImage($file, $maxFileSize = 500000, $thumbnail = false)
{
    // dd($file);
    $filePath = Storage::disk('public')->path($file);
    // $filePath = asset('storage/'.$file);
    $manager = new ImageManager(new Driver());
    $image = $manager->read($filePath);

    if ($image->width() > 1280) {
        $image->scaleDown(1280);
    }

    $extension = strtolower(pathinfo($file, PATHINFO_EXTENSION));
    $fileNameWithExt = 'thumb_' . basename($filePath);
    $fileNameWithoutExt = pathinfo($fileNameWithExt, PATHINFO_FILENAME);
    $targetPath = Storage::disk('public')->path('uploads/temp/' . $fileNameWithExt);

    if ($extension === 'png') {
        $image->toJpeg(90);
        $targetPath = Storage::disk('public')->path('uploads/temp/' . $fileNameWithoutExt . '.jpg');
    }

    $quality = 90;

    do {
        $image->save($targetPath, $quality);
        $fileSize = filesize($filePath);
        $quality -= 5;
    } while ($fileSize > $maxFileSize && $quality > 10);
}

function resizeImage($originalPath, $thumbPath, $width = 200, $height = 200, $position = 'center')
{
    if (!Storage::disk('public')->exists($thumbPath)) {
        Storage::disk('public')->makeDirectory($thumbPath);
    }

    $sourceFilePath = Storage::disk('public')->path($originalPath);

    // $targetFilePath = Storage::disk('public')->path($thumbPath);

    $fileName = basename($originalPath);
    $targetFilePath = Storage::disk('public')->path($thumbPath . '/' . $fileName);

    $manager = new ImageManager(new Driver());

    $image = $manager->read($sourceFilePath);
    $image->coverDown($width, $height, $position);
    $image->toJpeg()->save($targetFilePath);
}

function resizeAndMoveImage($file, $targetPath, $type)
{
    $sourceFile = 'uploads/temp/' . $file;
    $targetFile = $targetPath . '/' . $file;

    if (Storage::disk('public')->exists($targetFile)) {
        return ['success' => true, 'data' => ['filename' => $file]];
    }

    if (!Storage::disk('public')->exists($sourceFile)) {
        return ['success' => false, 'error' => 'File not found!'];
    }

    $filePath = storage_path('app/public/uploads/temp/' . $file);
    $mimeType = mime_content_type($filePath);

    $imageMimes = ['image/jpeg', 'image/png', 'image/jpg'];
    $isImage = in_array($mimeType, $imageMimes);

    if (!$isImage || !$type) {
        return moveImage('uploads/temp', $targetPath, $file, false, false);
    }

    $uploadConfig = config('global.image_config')[$type] ?? null;

    if (!$uploadConfig) {
        return moveImage('uploads/temp', $targetPath, $file, false, false);
    }

    [$width, $height] = getimagesize($filePath);

    $minWidth = $uploadConfig['min_width'];
    $ratioRequired = $uploadConfig['ratio'];
    $tolerance = 0.01;

    $requiredHeight = ceil($minWidth / $ratioRequired);
    $actualRatio = $width / $height;

    if (abs($actualRatio - $ratioRequired) > $tolerance) {
        return ['success' => false, 'error' => "The file should be of minimum {$minWidth}px x {$requiredHeight}px"];
    }

    $thumbnailRequired = $uploadConfig['thumbnail_required'];
    $thumbnailDivider = $uploadConfig['thumbnail_divider'];
    $thumbnailWidth = $thumbnailRequired ? $minWidth / $thumbnailDivider : 0;
    $thumbnailHeight = $thumbnailRequired ? $thumbnailWidth / $ratioRequired : 0;

    $moveRes = moveImage('uploads/temp', $targetPath, $file, false, $thumbnailRequired, $thumbnailWidth, $thumbnailHeight);
    return $moveRes;
}

function numberToWords($number)
{
    $ones = [
        0 => '',
        1 => 'One',
        2 => 'Two',
        3 => 'Three',
        4 => 'Four',
        5 => 'Five',
        6 => 'Six',
        7 => 'Seven',
        8 => 'Eight',
        9 => 'Nine',
        10 => 'Ten',
        11 => 'Eleven',
        12 => 'Twelve',
        13 => 'Thirteen',
        14 => 'Fourteen',
        15 => 'Fifteen',
        16 => 'Sixteen',
        17 => 'Seventeen',
        18 => 'Eighteen',
        19 => 'Nineteen',
    ];

    $tens = [
        2 => 'Twenty',
        3 => 'Thirty',
        4 => 'Forty',
        5 => 'Fifty',
        6 => 'Sixty',
        7 => 'Seventy',
        8 => 'Eighty',
        9 => 'Ninety',
    ];

    if ($number == 0) {
        return 'Zero';
    }

    if ($number < 20) {
        return $ones[$number];
    }

    if ($number < 100) {
        $tensDigit = intval($number / 10);
        $onesDigit = $number % 10;
        return $tens[$tensDigit] . ($onesDigit > 0 ? ' ' . $ones[$onesDigit] : '');
    }

    if ($number < 1000) {
        $hundreds = intval($number / 100);
        $remainder = $number % 100;
        $result = $ones[$hundreds] . ' Hundred';
        if ($remainder > 0) {
            $result .= ' ' . numberToWords($remainder);
        }
        return $result;
    }

    if ($number < 100000) {
        $thousands = intval($number / 1000);
        $remainder = $number % 1000;
        $result = numberToWords($thousands) . ' Thousand';
        if ($remainder > 0) {
            $result .= ' ' . numberToWords($remainder);
        }
        return $result;
    }

    if ($number < 10000000) {
        $lakhs = intval($number / 100000);
        $remainder = $number % 100000;
        $result = numberToWords($lakhs) . ' Lakh';
        if ($remainder > 0) {
            $result .= ' ' . numberToWords($remainder);
        }
        return $result;
    }

    $crores = intval($number / 10000000);
    $remainder = $number % 10000000;
    $result = numberToWords($crores) . ' Crore';
    if ($remainder > 0) {
        $result .= ' ' . numberToWords($remainder);
    }
    return $result;
}

/**
 * Store cause application data in impact table
 * This function is called when a cause is completed (is_completed = 1)
 *
 * @param \App\Models\CauseApplication $cause The cause application to store in impact table
 * @return void
 */
function storeCauseInImpact($cause, $pdfUrl = null)
{
    try {
        $impact = Impact::firstOrNew([
            'donation_id' => $cause->id,
            'donation_type_id' => 1,
        ]);

        $impact->title = $cause->name;
        $impact->description = $cause->description;
        $impact->short_description = $cause->short_description ?? null;
        $impact->amount = $cause->total_amount;
        $impact->before_images = $cause->photos;
        $impact->primary_image = $cause->thumbnail_image ?? null;
        $impact->publish_date = $cause->created_at ?? Carbon::now();
        $impact->is_published = 0;

        // Store PDF full URL if provided
        if ($pdfUrl) {
            $impact->completion_pdf_url = $pdfUrl;
        }

        $impact->save();
    } catch (\Exception $e) {
        Log::error('Failed to store cause in impact table: ' . $e->getMessage(), [
            'cause_id' => $cause->id,
            'error' => $e->getTraceAsString(),
        ]);
    }
}

/**
 * Store project data in impact table
 * This function is called when a project is completed (is_completed = 1)
 *
 * @param \App\Models\Project $project The project to store in impact table
 * @param string|null $pdfUrl Optional PDF URL to store
 * @return void
 */
function storeProjectInImpact($project, $pdfUrl = null)
{
    try {
        $impact = Impact::firstOrNew([
            'donation_id' => $project->id,
            'donation_type_id' => 3, // 3 = projects
        ]);

        if (!$impact->exists) {
            $impact->title = $project->title;
            $impact->description = $project->description;
            $impact->short_description = $project->sub_title ?? null;
            $impact->amount = $project->budget ?? ($project->raised_amount ?? 0);
            $impact->before_images = $project->before_project_images;
            $impact->primary_image = $project->primary_image ?? null;
            $impact->publish_date = $project->created_at ?? Carbon::now();
            $impact->feedback_video = $project->feedback_video ?? null;
            $impact->thankyou_video = $project->thankyou_video ?? null;
        }

        // Store PDF full URL if provided
        if ($pdfUrl) {
            $impact->completion_pdf_url = $pdfUrl;
        }

        $impact->save();
    } catch (\Exception $e) {
        Log::error('Failed to store project in impact table: ' . $e->getMessage(), [
            'project_id' => $project->id,
            'error' => $e->getTraceAsString(),
        ]);
    }
}

function generateCompletionPdf($entity, $donationTypeId)
{
    try {
        // Get all utilization records with relationships
        $utilizations = DonationUtilization::with('paymentType')
            ->where('donation_type_id', $donationTypeId)
            ->where('donation_id', $entity->id)
            ->orderBy('utilization_date', 'asc')
            ->get();

        if ($donationTypeId == 1) {
            // Generate PDF for completed cause and return URL
            return generateCauseCompletionPdf($entity, $utilizations);
        } elseif ($donationTypeId == 3) {
            // Generate PDF for completed project and return URL
            return generateProjectCompletionPdf($entity, $utilizations);
        }
    } catch (\Exception $e) {
        Log::error('Failed to generate completion PDF', [
            'entity_id' => $entity->id,
            'donation_type_id' => $donationTypeId,
            'error' => $e->getMessage(),
            'trace' => $e->getTraceAsString(),
        ]);
        return null;
    }
}

function generateCauseCompletionPdf($cause, $utilizations)
{
    try {
        // Load relationships
        $cause->load('entityRegistration', 'donations', 'causeApplicationCategories.causeCategory');

        // Calculate totals
        $totalRaised = $cause->settled_amount ?? 0;
        $totalUtilized = $cause->utilized_amount ?? 0;
        $totalDonors = $cause->donations()->count();

        // Generate PDF
        $pdf = Pdf::loadView('reports.completed-cause', [
            'cause' => $cause,
            'utilizations' => $utilizations,
            'totalRaised' => $totalRaised,
            'totalUtilized' => $totalUtilized,
            'totalDonors' => $totalDonors,
            'completionDate' => Carbon::now()->format('d M Y'),
        ], [], [
            'format' => 'A4',
            'orientation' => 'P',
            'margin_top' => 15,
            'margin_bottom' => 15,
            'margin_header' => 5,
            'margin_footer' => 5,
        ]);

        // Generate filename
        $filename = 'completed-cause-' . $cause->id . '-' . time() . '.pdf';
        $directory = 'uploads/completion-reports';

        // Create directory if it doesn't exist
        if (!Storage::disk('public')->exists($directory)) {
            Storage::disk('public')->makeDirectory($directory);
        }

        // Save PDF to storage
        $pdfPath = $directory . '/' . $filename;
        Storage::disk('public')->put($pdfPath, $pdf->output());

        // Get full URL
        $pdfUrl = Storage::disk('public')->url($pdfPath);

        Log::info('Completion PDF generated for cause', [
            'cause_id' => $cause->id,
            'pdf_path' => $pdfPath,
            'pdf_url' => $pdfUrl,
        ]);

        return $pdfUrl;
    } catch (\Exception $e) {
        Log::error('Failed to generate cause completion PDF', [
            'cause_id' => $cause->id,
            'error' => $e->getMessage(),
        ]);
        return null;
    }
}

function generateProjectCompletionPdf($project, $utilizations)
{
    try {
        // Load relationships
        $project->load('initiative');

        // Calculate totals
        $totalBudget = $project->budget ?? 0;
        $totalUtilized = $project->utilized_amount ?? 0;

        // Generate PDF
        $pdf = Pdf::loadView('reports.completed-project', [
            'project' => $project,
            'utilizations' => $utilizations,
            'totalBudget' => $totalBudget,
            'totalUtilized' => $totalUtilized,
            'completionDate' => Carbon::now()->format('d M Y'),
        ], [], [
            'format' => 'A4',
            'orientation' => 'P',
            'margin_top' => 15,
            'margin_bottom' => 15,
            'margin_header' => 5,
            'margin_footer' => 5,
        ]);

        // Generate filename
        $filename = 'completed-project-' . $project->id . '-' . time() . '.pdf';
        $directory = 'uploads/projects/pdfs';

        // Create directory if it doesn't exist
        if (!Storage::disk('public')->exists($directory)) {
            Storage::disk('public')->makeDirectory($directory);
        }

        // Save PDF to storage
        $pdfPath = $directory . '/' . $filename;
        Storage::disk('public')->put($pdfPath, $pdf->output());

        // Save the PDF path to the project model
        $project->pdf_file = $filename;
        $project->save();

        // Get full URL
        $pdfUrl = Storage::disk('public')->url($pdfPath);

        Log::info('Completion PDF generated for project', [
            'project_id' => $project->id,
            'pdf_path' => $pdfPath,
            'pdf_url' => $pdfUrl,
        ]);

        return $pdfUrl;
    } catch (\Exception $e) {
        Log::error('Failed to generate project completion PDF', [
            'project_id' => $project->id,
            'error' => $e->getMessage(),
        ]);
        return null;
    }
}
