<?php

namespace App\Repositories;

use App\Models\UserAddress;
use App\Models\UserProfile;
use Illuminate\Support\Facades\DB;

/**
 * ProfileRepository
 */
class ProfileRepository
{
    protected $profile;

    protected $address;

    /**
     * Method __construct
     *
     * @param  UserProfile  $userProfile  [explicite description]
     * @param  UserAddress  $userAddress  [explicite description]
     * @return void
     */
    public function __construct(UserProfile $userProfile, UserAddress $userAddress)
    {
        $this->profile = $userProfile;
        $this->address = $userAddress;
    }

    /**
     * Method getUserProfileByUserId
     *
     * @param  $userId  $userId [explicite description]
     * @return void
     */
    public function getUserProfileByUserId($userId)
    {
        return $this->profile->where(UserProfile::USER_ID, $userId)->first();
    }

    /**
     * Method getUserAddressesByUserId
     *
     * @param  $userId  $userId [explicite description]
     * @return void
     */
    public function getUserAddressesByUserId($userId)
    {
        return $this->address->where(UserAddress::USER_ID, $userId)->first();
    }

    /**
     * Method updateOrCreateProfile
     *
     * @param  $userId  $userId [explicite description]
     * @param  $profileData  $profileData [explicite description]
     * @param  $addressData  $addressData [explicite description]
     * @return void
     */
    public function updateOrCreateProfile($userId, $profileData, $addressData)
    {
        DB::beginTransaction();

        try {
            $profile = $this->profile->updateOrCreate(
                [UserProfile::USER_ID => $userId],
                [
                    UserProfile::FIRST_NAME => $profileData['first_name'] ?? null,
                    UserProfile::LAST_NAME => $profileData['last_name'] ?? null,
                    UserProfile::BIO => $profileData['bio'] ?? null,
                    UserProfile::PHONE_NUMBER => $profileData['phone_number'] ?? null,
                    UserProfile::DATE_OF_BIRTH => $profileData['date_of_birth'] ?? null,
                    UserProfile::GENDER => $profileData['gender'] ?? null,
                ]
            );

            $address = $this->address->updateOrCreate(
                [UserAddress::USER_ID => $userId],
                [
                    UserAddress::STREET_ADDRESS => $addressData['street_address'] ?? null,
                    UserAddress::CITY => $addressData['city'] ?? null,
                    UserAddress::STATE => $addressData['state'] ?? null,
                    UserAddress::POSTAL_CODE => $addressData['postal_code'] ?? null,
                    UserAddress::COUNTRY => $addressData['country'] ?? null,
                    UserAddress::ADDRESS_TYPE => 'residential',
                ]
            );

            DB::commit();

            return [
                'profile' => $profile,
                'address' => $address,
            ];
        } catch (\Exception $e) {
            DB::rollBack();
            throw new \Exception('Failed to update profile. Please try again.');
        }
    }
}
