<?php

namespace App\Http\Controllers;

use App\Repositories\ProfileRepository;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

/**
 * ProfileController
 */
class ProfileController extends Controller
{
    protected $profileRepo;

    /**
     * Method __construct
     *
     * @param  ProfileRepository  $profileRepo  [explicite description]
     * @return void
     */
    public function __construct(ProfileRepository $profileRepo)
    {
        $this->profileRepo = $profileRepo;
    }

    /**
     * Method dashboard
     *
     * @return void
     */
    public function dashboard()
    {

        return view('profile.dashboard');
    }

    /**
     * Method editProfile
     *
     * @return void
     */
    public function editProfile()
    {
        $user = Auth::user();
        $userProfile = $this->profileRepo->getUserProfileByUserId($user->id);
        $userAddress = $this->profileRepo->getUserAddressesByUserId($user->id);

        return view('profile.edit', [
            'userProfile' => $userProfile,
            'userAddress' => $userAddress,
        ]);
    }

    /**
     * Method updateProfile
     *
     * @param  Request  $request  [explicite description]
     * @return void
     */
    public function updateProfile(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'bio' => 'nullable|string',
            'phone_number' => 'nullable|string|max:20',
            'date_of_birth' => 'nullable|date',
            'gender' => 'nullable|in:male,female,other',
            'street_address' => 'nullable|string|max:255',
            'city' => 'nullable|string|max:255',
            'state' => 'nullable|string|max:255',
            'postal_code' => 'nullable|string|max:10',
            'country' => 'required|string|max:255', // ✅ Required now
        ]);

        if ($validator->fails()) {
            return redirect()
                ->back()
                ->withErrors($validator)
                ->withInput();
        }

        $userId = Auth::user()->id;

        try {
            $this->profileRepo->updateOrCreateProfile($userId, $request->only([
                'first_name',
                'last_name',
                'bio',
                'phone_number',
                'date_of_birth',
                'gender',
            ]), $request->only([
                'street_address',
                'city',
                'state',
                'postal_code',
                'country',
            ]));

            return redirect()
                ->back()
                ->with('success', 'Profile updated successfully!');
        } catch (\Exception $e) {
            return redirect()
                ->back()
                ->withInput()
                ->with('error', 'Failed to update profile: '.$e->getMessage());
        }
    }
}
