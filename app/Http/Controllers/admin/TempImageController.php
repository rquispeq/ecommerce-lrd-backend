<?php
// TODO: implement creation of directories uploads/temp/thumb in public folder
namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\TempImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Intervention\Image\Drivers\Gd\Driver;
use Intervention\Image\ImageManager;

class TempImageController extends Controller
{

    public function __construct()
    {
        $this->createFolderTemp();
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'image' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'errors' => $validator->messages()
            ], 400);
        }

        $tempImage = new TempImage();
        $tempImage->name = "Dummy name";
        $tempImage->save();

        $imageName = time() . '.' . $request->image->extension();

        $image = $request->file('image');
        $image->move(public_path('uploads/temp'), $imageName);

        $tempImage->name = $imageName;
        $tempImage->save();

        $manager = new ImageManager(Driver::class);
        $img = $manager->read(public_path('uploads/temp/' . $imageName));
        $img->coverDown(400, 450);
        $img->save(public_path('uploads/temp/thumb/' . $imageName));


        return response()->json([
            'message' => 'Image uploaded successfully',
            'data' => $tempImage
        ], 201);
    }

    private function createFolderTemp(){
        if (!file_exists(public_path('uploads/temp'))) {
            mkdir(public_path('uploads/temp'), 0755, true);
        }

        if (!file_exists(public_path('uploads/temp/thumb'))) {
            mkdir(public_path('uploads/temp/thumb'), 0755, true);
        }
    }
}
