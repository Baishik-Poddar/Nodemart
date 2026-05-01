<?php
namespace App\Services\Admin;
use Auth;
use Hash;
use App\Models\Admin;
use App\Models\AdminsRole;
use Illuminate\Support\Facades\DB;
use Intervention\Image\Laravel\Facades\Image;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;
class AdminService
{
    public function login($data)
    {
        $admin = Admin::where('email', $data['email'])->first();

        if ($admin) {
            if ($admin->status == 0) {
                return "inactive"; // Return status if the account is inactive
            }

            if (Auth::guard('admin')->attempt([
                'email'    => $data['email'],
                'password' => $data['password'],
                'status'   => 1
            ])) {
                // Remember Admin Email and Password
                if (!empty($data['remember'])) {
                    setcookie("email", $data['email'], time() + 3600);
                    setcookie("password", $data['password'], time() + 3600);
                } else {
                    setcookie("email", "");
                    setcookie("password", "");
                }
                return "success"; // Return success if login is successful
            } else {
                return "invalid_credentials"; // Return invalid if credentials are incorrect
            }
        } else {
            return "invalid_credentials"; // Return invalid if email is not found
        }
    }


    public function verifyPassword($data)
    {
        if(Hash::check($data['current_password'], Auth::guard('admin')->user()->password )){
            return true;
        }
        else{
            return false;
        }
    }

    public function updatePassword($data)
    {
        if(Hash::check($data['current_password'], Auth::guard('admin')->user()->password))
            {
                // Check if new password and confirm password matches
                if($data['new_password'] == $data['confirm_password'])
                    {
                        Admin::where('email',Auth::guard('admin')->user()->email)->update(['password'=>bcrypt($data['new_password'])]);
                        $status = "success";
                        $message = "Password has been updated successfully.";
                    }
                else
                {
                    $status="Error";
                    $message = "New Password and Confirm Password must match!";
                }
            }
        else
            {
                $status="error";
                $message= "Your current password is incorrect";
            }
        return["status"=>$status, "message"=>$message];
    }

    public function updateDetails($r)
    {
        $data = $r->all();
        // Upload Admin Image
        if ($r->hasFile('image')) 
        {
            $image_tmp = $r->file('image');
            if ($image_tmp->isValid()) 
            {
                $manager = new ImageManager(new Driver());
                $image = $manager->read($image_tmp);
                $extension = $image_tmp->getClientOriginalExtension();
                $imageName = rand(111, 99999) . '.' . $extension;
                $image_path = 'admin/photos/' . $imageName;
                $image->save($image_path);
            }
        } 
        elseif (!empty($data['current_image']))
        {
            $imageName = $data['current_image'];
        } 
        else 
        {
            $imageName = "";
        }
        // Update Admin details
        Admin::where('email',Auth::guard('admin')->user()->email)->update([
            'name'=> $data['name'],
            'mobile'=> $data['mobile'],
            'image' => $imageName
        ]); 
    }
    public function deleteProfileImage($adminId)
    {
        $profileImage = Admin::where('id', $adminId)->value('image');
        if ($profileImage) 
        {
            $profile_image_path = 'admin/photos/'.$profileImage;
            if (file_exists(public_path($profile_image_path))) 
            {
                unlink(public_path($profile_image_path));
            }
            Admin::where('id', $adminId)->update(['image' => null]);
            return ['status' => true, 'message' => 'Profile image deleted successfully!'];
        }
        return ['status' => false, 'message' => 'Profile image not found!'];
    }
    public function subadmins() 
    {
        $subadmins = Admin::where('role', 'subadmin')->get();
        return $subadmins;
    }
    public function updateSubadminStatus($data)
    {
        $admin = Admin::findOrFail($data['subadmin_id']);
        $newStatus = ($admin->status == 1) ? 0 : 1; // Flip the current bits
        $admin->update(['status' => $newStatus]);
        return $newStatus;
    }
    public function deleteSubadmin($id)
    {
        // Delete Sub Admin
        Admin::where('id', $id)->delete();
        $message = 'Subadmin deleted successfully!';
        return ["message" => $message];
    }
    public function addEditSubadmin($request)
    {
        $data = $request->all();

        if(isset($data['id']) && $data['id']!=""){
            $subadmindata = Admin::find($data['id']);
            $message = "Subadmin updated successfully!";
        } else {
            $subadmindata = new Admin;
            $message = "Subadmin added successfully!";
        }

        // Upload Admin Image
        if($request->hasFile('image')){
            $image_tmp = $request->file('image');
            if($image_tmp->isValid()){
                // create image manager with desired driver
                $manager = new ImageManager(new Driver());

                // read image from file system
                $image = $manager->read($image_tmp);

                // Get Image Extension
                $extension = $image_tmp->getClientOriginalExtension();

                // Generate New Image Name
                $imageName = rand(111,99999).'.'.$extension;
                $image_path = 'admin/photos/'.$imageName;

                // save image in specified path
                $image->save($image_path);
            }
        } else if(!empty($data['current_image'])){
            $imageName = $data['current_image'];
        } else {
            $imageName = "";
        }

        $subadmindata->image = $imageName;
        $subadmindata->name = $data['name'];
        $subadmindata->mobile = $data['mobile'];

        if(!isset($data['id'])){
            $subadmindata->email = $data['email'];
            $subadmindata->role = 'subadmin';
            $subadmindata->permissions = null;
            $subadmindata->status = 1;
        }

        if($data['password']!=""){
            $subadmindata->password = bcrypt($data['password']);
        }

        $subadmindata->save();
        return array("message"=>$message);
    }
    // Update subadmin roles
    public function updateRole($request)
    {
        $data = $request->all();
        $moduleKeys = ['categories', 'products', 'brands', 'orders', 'vendors'];
        $permissions = [];

        DB::transaction(function () use ($data, $moduleKeys, &$permissions) {
            AdminsRole::where('subadmin_id', $data['subadmin_id'])->delete();

            foreach ($moduleKeys as $module) {
                $value = $data[$module] ?? [];
                $view = !empty($value['view']) ? 1 : 0;
                $edit = !empty($value['edit']) ? 1 : 0;
                $full = !empty($value['full']) ? 1 : 0;

                if (!$view && !$edit && !$full) {
                    continue;
                }

                AdminsRole::create([
                    'subadmin_id' => $data['subadmin_id'],
                    'module' => $module,
                    'view_access' => $view,
                    'edit_access' => $edit,
                    'full_access' => $full,
                ]);

                $permissions[$module] = [
                    'view' => $view === 1,
                    'edit' => $edit === 1,
                    'full' => $full === 1,
                ];
            }

            Admin::where('id', $data['subadmin_id'])->update([
                'permissions' => empty($permissions) ? null : $permissions,
            ]);
        });

        return ['message' => 'Subadmin Roles updated successfully!'];
    }
}