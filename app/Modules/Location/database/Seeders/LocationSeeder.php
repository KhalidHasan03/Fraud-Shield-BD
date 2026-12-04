<?php

declare(strict_types=1);

namespace App\Modules\Location\Database\Seeders;

use App\Modules\Location\Models\District;
use App\Modules\Location\Models\Division;
use App\Modules\Location\Models\Upazila;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class LocationSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function (): void {
            foreach ($this->data() as $divisionName => $division) {
                $divisionModel = Division::query()->updateOrCreate(
                    ['code' => $division['code']],
                    [
                        'name_bn' => $division['name_bn'],
                        'name_en' => $divisionName,
                        'slug' => Str::slug($divisionName),
                    ],
                );

                $districtNumber = 0;

                foreach ($division['districts'] as $districtName => $district) {
                    $districtNumber++;
                    $districtCode = $division['code'].'-'.str_pad((string) $districtNumber, 2, '0', STR_PAD_LEFT);

                    $districtModel = District::query()->updateOrCreate(
                        ['code' => $districtCode],
                        [
                            'division_id' => $divisionModel->getKey(),
                            'name_bn' => $district['name_bn'],
                            'name_en' => $districtName,
                            'slug' => Str::slug($districtName.'-'.$divisionName),
                        ],
                    );

                    $upazilaNumber = 0;

                    foreach ($district['upazilas'] as $upazilaName => $upazilaNameBn) {
                        $upazilaNumber++;
                        $upazilaCode = $districtCode.'-'.str_pad((string) $upazilaNumber, 2, '0', STR_PAD_LEFT);

                        Upazila::query()->updateOrCreate(
                            ['code' => $upazilaCode],
                            [
                                'district_id' => $districtModel->getKey(),
                                'name_bn' => $upazilaNameBn,
                                'name_en' => $upazilaName,
                                'slug' => Str::slug($upazilaName.'-'.$districtName),
                            ],
                        );
                    }
                }
            }
        });
    }

    /**
     * Bangladesh administrative reference data. English names are array keys;
     * Bangla names are stored explicitly so both locales are authoritative.
     *
     * @return array<string, array{code: string, name_bn: string, districts: array<string, array{name_bn: string, upazilas: array<string, string>}>}>
     */
    private function data(): array
    {
        return [
            'Barishal' => [
                'code' => 'BD-A',
                'name_bn' => 'বরিশাল',
                'districts' => [
                    'Barguna' => [
                        'name_bn' => 'বরগুনা',
                        'upazilas' => [
                            'Amtali' => 'আমতলী',
                            'Barguna Sadar' => 'বরগুনা সদর',
                            'Bamna' => 'বামনা',
                            'Betagi' => 'বেতাগী',
                            'Patharghata' => 'পাথরঘাটা',
                            'Taltali' => 'তালতলী',
                        ],
                    ],
                    'Barishal' => [
                        'name_bn' => 'বরিশাল',
                        'upazilas' => [
                            'Barishal Sadar' => 'বরিশাল সদর',
                            'Bakerganj' => 'বাকেরগঞ্জ',
                            'Babuganj' => 'বাবুগঞ্জ',
                            'Wazirpur' => 'উজিরপুর',
                            'Banaripara' => 'বানারীপাড়া',
                            'Gournadi' => 'গৌরনদী',
                            'Agailjhara' => 'আগৈলঝাড়া',
                            'Mehendiganj' => 'মেহেন্দিগঞ্জ',
                            'Muladi' => 'মুলাদী',
                            'Hizla' => 'হিজলা',
                        ],
                    ],
                    'Bhola' => [
                        'name_bn' => 'ভোলা',
                        'upazilas' => [
                            'Bhola Sadar' => 'ভোলা সদর',
                            'Borhanuddin' => 'বোরহানউদ্দিন',
                            'Char Fasson' => 'চরফ্যাশন',
                            'Daulatkhan' => 'দৌলতখান',
                            'Lalmohan' => 'লালমোহন',
                            'Manpura' => 'মনপুরা',
                            'Tazumuddin' => 'তজুমদ্দিন',
                        ],
                    ],
                    'Jhalokathi' => [
                        'name_bn' => 'ঝালকাঠি',
                        'upazilas' => [
                            'Jhalokathi Sadar' => 'ঝালকাঠি সদর',
                            'Kathalia' => 'কাঠালিয়া',
                            'Nalchity' => 'নলছিটি',
                            'Rajapur' => 'রাজাপুর',
                        ],
                    ],
                    'Patuakhali' => [
                        'name_bn' => 'পটুয়াখালী',
                        'upazilas' => [
                            'Patuakhali Sadar' => 'পটুয়াখালী সদর',
                            'Bauphal' => 'বাউফল',
                            'Dashmina' => 'দশমিনা',
                            'Galachipa' => 'গলাচিপা',
                            'Kalapara' => 'কলাপাড়া',
                            'Mirzaganj' => 'মির্জাগঞ্জ',
                            'Rangabali' => 'রাঙ্গাবালী',
                            'Dumki' => 'দুমকি',
                        ],
                    ],
                    'Pirojpur' => [
                        'name_bn' => 'পিরোজপুর',
                        'upazilas' => [
                            'Pirojpur Sadar' => 'পিরোজপুর সদর',
                            'Bhandaria' => 'ভান্ডারিয়া',
                            'Kawkhali' => 'কাউখালী',
                            'Mathbaria' => 'মঠবাড়িয়া',
                            'Nazirpur' => 'নাজিরপুর',
                            'Nesarabad' => 'নেসারাবাদ',
                            'Zianagar' => 'জিয়ানগর',
                        ],
                    ],
                ],
            ],
            'Chattogram' => [
                'code' => 'BD-B',
                'name_bn' => 'চট্টগ্রাম',
                'districts' => [
                    'Bandarban' => [
                        'name_bn' => 'বান্দরবান',
                        'upazilas' => [
                            'Bandarban Sadar' => 'বান্দরবান সদর',
                            'Alikadam' => 'আলীকদম',
                            'Lama' => 'লামা',
                            'Naikhongchhari' => 'নাইক্ষ্যংছড়ি',
                            'Rowangchhari' => 'রোয়াংছড়ি',
                            'Ruma' => 'রুমা',
                            'Thanchi' => 'থানচি',
                        ],
                    ],
                    'Brahmanbaria' => [
                        'name_bn' => 'ব্রাহ্মণবাড়িয়া',
                        'upazilas' => [
                            'Brahmanbaria Sadar' => 'ব্রাহ্মণবাড়িয়া সদর',
                            'Ashuganj' => 'আশুগঞ্জ',
                            'Bancharampur' => 'বাঞ্ছারামপুর',
                            'Bijoynagar' => 'বিজয়নগর',
                            'Kasba' => 'কসবা',
                            'Nabinagar' => 'নবীনগর',
                            'Nasirnagar' => 'নাসিরনগর',
                            'Sarail' => 'সরাইল',
                            'Akhaura' => 'আখাউড়া',
                        ],
                    ],
                    'Chandpur' => [
                        'name_bn' => 'চাঁদপুর',
                        'upazilas' => [
                            'Chandpur Sadar' => 'চাঁদপুর সদর',
                            'Faridganj' => 'ফরিদগঞ্জ',
                            'Haimchar' => 'হাইমচর',
                            'Haziganj' => 'হাজীগঞ্জ',
                            'Kachua' => 'কচুয়া',
                            'Matlab Dakshin' => 'মতলব দক্ষিণ',
                            'Matlab Uttar' => 'মতলব উত্তর',
                            'Shahrasti' => 'শাহরাস্তি',
                        ],
                    ],
                    'Chattogram' => [
                        'name_bn' => 'চট্টগ্রাম',
                        'upazilas' => [
                            'Anwara' => 'আনোয়ারা',
                            'Banshkhali' => 'বাঁশখালী',
                            'Boalkhali' => 'বোয়ালখালী',
                            'Chandanaish' => 'চন্দনাইশ',
                            'Fatikchhari' => 'ফটিকছড়ি',
                            'Hathazari' => 'হাটহাজারী',
                            'Lohagara' => 'লোহাগাড়া',
                            'Mirsharai' => 'মীরসরাই',
                            'Patiya' => 'পটিয়া',
                            'Rangunia' => 'রাঙ্গুনিয়া',
                            'Raozan' => 'রাউজান',
                            'Sandwip' => 'সন্দ্বীপ',
                            'Satkania' => 'সাতকানিয়া',
                            'Sitakunda' => 'সীতাকুণ্ড',
                            'Karnaphuli' => 'কর্ণফুলী',
                        ],
                    ],
                    "Cox's Bazar" => [
                        'name_bn' => 'কক্সবাজার',
                        'upazilas' => [
                            "Cox's Bazar Sadar" => 'কক্সবাজার সদর',
                            'Chakaria' => 'চকরিয়া',
                            'Kutubdia' => 'কুতুবদিয়া',
                            'Maheshkhali' => 'মহেশখালী',
                            'Ramu' => 'রামু',
                            'Teknaf' => 'টেকনাফ',
                            'Ukhia' => 'উখিয়া',
                            'Pekua' => 'পেকুয়া',
                        ],
                    ],
                    'Cumilla' => [
                        'name_bn' => 'কুমিল্লা',
                        'upazilas' => [
                            'Cumilla Sadar' => 'কুমিল্লা সদর',
                            'Adarsha Sadar' => 'আদর্শ সদর',
                            'Sadar Dakshin' => 'সদর দক্ষিণ',
                            'Barura' => 'বরুড়া',
                            'Brahmanpara' => 'ব্রাহ্মণপাড়া',
                            'Burichang' => 'বুড়িচং',
                            'Chandina' => 'চান্দিনা',
                            'Chauddagram' => 'চৌদ্দগ্রাম',
                            'Daudkandi' => 'দাউদকান্দি',
                            'Debidwar' => 'দেবিদ্বার',
                            'Homna' => 'হোমনা',
                            'Laksam' => 'লাকসাম',
                            'Meghna' => 'মেঘনা',
                            'Monohorgonj' => 'মনোহরগঞ্জ',
                            'Muradnagar' => 'মুরাদনগর',
                            'Nangalkot' => 'নাঙ্গলকোট',
                            'Titas' => 'তিতাস',
                        ],
                    ],
                    'Feni' => [
                        'name_bn' => 'ফেনী',
                        'upazilas' => [
                            'Feni Sadar' => 'ফেনী সদর',
                            'Chhagalnaiya' => 'ছাগলনাইয়া',
                            'Daganbhuiyan' => 'দাগনভূঞা',
                            'Parshuram' => 'পরশুরাম',
                            'Sonagazi' => 'সোনাগাজী',
                            'Fulgazi' => 'ফুলগাজী',
                        ],
                    ],
                    'Khagrachhari' => [
                        'name_bn' => 'খাগড়াছড়ি',
                        'upazilas' => [
                            'Khagrachhari Sadar' => 'খাগড়াছড়ি সদর',
                            'Dighinala' => 'দীঘিনালা',
                            'Lakshmichhari' => 'লক্ষ্মীছড়ি',
                            'Mahalchhari' => 'মহালছড়ি',
                            'Manikchhari' => 'মানিকছড়ি',
                            'Matiranga' => 'মাটিরাঙ্গা',
                            'Panchhari' => 'পানছড়ি',
                            'Ramgarh' => 'রামগড়',
                        ],
                    ],
                    'Lakshmipur' => [
                        'name_bn' => 'লক্ষ্মীপুর',
                        'upazilas' => [
                            'Lakshmipur Sadar' => 'লক্ষ্মীপুর সদর',
                            'Kamalnagar' => 'কমলনগর',
                            'Raipur' => 'রায়পুর',
                            'Ramganj' => 'রামগঞ্জ',
                            'Ramgati' => 'রামগতি',
                        ],
                    ],
                    'Noakhali' => [
                        'name_bn' => 'নোয়াখালী',
                        'upazilas' => [
                            'Noakhali Sadar' => 'নোয়াখালী সদর',
                            'Begumganj' => 'বেগমগঞ্জ',
                            'Chatkhil' => 'চাটখিল',
                            'Companiganj' => 'কোম্পানীগঞ্জ',
                            'Hatiya' => 'হাতিয়া',
                            'Kabirhat' => 'কবিরহাট',
                            'Senbagh' => 'সেনবাগ',
                            'Sonaimuri' => 'সোনাইমুড়ী',
                            'Subarnachar' => 'সুবর্ণচর',
                        ],
                    ],
                    'Rangamati' => [
                        'name_bn' => 'রাঙ্গামাটি',
                        'upazilas' => [
                            'Rangamati Sadar' => 'রাঙ্গামাটি সদর',
                            'Baghaichhari' => 'বাঘাইছড়ি',
                            'Barkal' => 'বরকল',
                            'Juraichhari' => 'জুরাছড়ি',
                            'Kaptai' => 'কাপ্তাই',
                            'Kawkhali' => 'কাউখালী',
                            'Langadu' => 'লংগদু',
                            'Naniarchar' => 'নানিয়ারচর',
                            'Rajasthali' => 'রাজস্থলী',
                            'Belaichhari' => 'বিলাইছড়ি',
                        ],
                    ],
                ],
            ],
            'Dhaka' => [
                'code' => 'BD-C',
                'name_bn' => 'ঢাকা',
                'districts' => [
                    'Dhaka' => [
                        'name_bn' => 'ঢাকা',
                        'upazilas' => [
                            'Dhamrai' => 'ধামরাই',
                            'Dohar' => 'দোহার',
                            'Keraniganj' => 'কেরানীগঞ্জ',
                            'Nawabganj' => 'নবাবগঞ্জ',
                            'Savar' => 'সাভার',
                        ],
                    ],
                    'Faridpur' => [
                        'name_bn' => 'ফরিদপুর',
                        'upazilas' => [
                            'Faridpur Sadar' => 'ফরিদপুর সদর',
                            'Alfadanga' => 'আলফাডাঙ্গা',
                            'Bhanga' => 'ভাঙ্গা',
                            'Boalmari' => 'বোয়ালমারী',
                            'Charbhadrasan' => 'চরভদ্রাসন',
                            'Madhukhali' => 'মধুখালী',
                            'Nagarkanda' => 'নগরকান্দা',
                            'Sadarpur' => 'সদরপুর',
                            'Saltha' => 'সালথা',
                        ],
                    ],
                    'Gazipur' => [
                        'name_bn' => 'গাজীপুর',
                        'upazilas' => [
                            'Gazipur Sadar' => 'গাজীপুর সদর',
                            'Kaliakair' => 'কালিয়াকৈর',
                            'Kapasia' => 'কাপাসিয়া',
                            'Sreepur' => 'শ্রীপুর',
                            'Kaliganj' => 'কালীগঞ্জ',
                        ],
                    ],
                    'Gopalganj' => [
                        'name_bn' => 'গোপালগঞ্জ',
                        'upazilas' => [
                            'Gopalganj Sadar' => 'গোপালগঞ্জ সদর',
                            'Kashiani' => 'কাশিয়ানী',
                            'Kotalipara' => 'কোটালীপাড়া',
                            'Muksudpur' => 'মুকসুদপুর',
                            'Tungipara' => 'টুঙ্গিপাড়া',
                        ],
                    ],
                    'Kishoreganj' => [
                        'name_bn' => 'কিশোরগঞ্জ',
                        'upazilas' => [
                            'Kishoreganj Sadar' => 'কিশোরগঞ্জ সদর',
                            'Austagram' => 'অষ্টগ্রাম',
                            'Bajitpur' => 'বাজিতপুর',
                            'Bhairab' => 'ভৈরব',
                            'Hossainpur' => 'হোসেনপুর',
                            'Itna' => 'ইটনা',
                            'Karimganj' => 'করিমগঞ্জ',
                            'Katiadi' => 'কটিয়াদী',
                            'Kuliarchar' => 'কুলিয়ারচর',
                            'Mithamain' => 'মিঠামইন',
                            'Nikli' => 'নিকলী',
                            'Pakundia' => 'পাকুন্দিয়া',
                            'Tarail' => 'তাড়াইল',
                        ],
                    ],
                    'Madaripur' => [
                        'name_bn' => 'মাদারীপুর',
                        'upazilas' => [
                            'Madaripur Sadar' => 'মাদারীপুর সদর',
                            'Kalkini' => 'কালকিনি',
                            'Rajoir' => 'রাজৈর',
                            'Shibchar' => 'শিবচর',
                            'Dasar' => 'দশর',
                        ],
                    ],
                    'Manikganj' => [
                        'name_bn' => 'মানিকগঞ্জ',
                        'upazilas' => [
                            'Manikganj Sadar' => 'মানিকগঞ্জ সদর',
                            'Daulatpur' => 'দৌলতপুর',
                            'Ghior' => 'ঘিওর',
                            'Harirampur' => 'হরিরামপুর',
                            'Saturia' => 'সাটুরিয়া',
                            'Shibalaya' => 'শিবালয়',
                            'Singair' => 'সিংগাইর',
                        ],
                    ],
                    'Munshiganj' => [
                        'name_bn' => 'মুন্সিগঞ্জ',
                        'upazilas' => [
                            'Munshiganj Sadar' => 'মুন্সিগঞ্জ সদর',
                            'Gazaria' => 'গজারিয়া',
                            'Lohajang' => 'লৌহজং',
                            'Sirajdikhan' => 'সিরাজদিখান',
                            'Sreenagar' => 'শ্রীনগর',
                            'Tongibari' => 'টংগীবাড়ী',
                        ],
                    ],
                    'Narayanganj' => [
                        'name_bn' => 'নারায়ণগঞ্জ',
                        'upazilas' => [
                            'Narayanganj Sadar' => 'নারায়ণগঞ্জ সদর',
                            'Araihazar' => 'আড়াইহাজার',
                            'Bandar' => 'বন্দর',
                            'Rupganj' => 'রূপগঞ্জ',
                            'Sonargaon' => 'সোনারগাঁও',
                        ],
                    ],
                    'Narsingdi' => [
                        'name_bn' => 'নরসিংদী',
                        'upazilas' => [
                            'Narsingdi Sadar' => 'নরসিংদী সদর',
                            'Belabo' => 'বেলাবো',
                            'Monohardi' => 'মনোহরদী',
                            'Palash' => 'পলাশ',
                            'Raipura' => 'রায়পুরা',
                            'Shibpur' => 'শিবপুর',
                        ],
                    ],
                    'Rajbari' => [
                        'name_bn' => 'রাজবাড়ী',
                        'upazilas' => [
                            'Rajbari Sadar' => 'রাজবাড়ী সদর',
                            'Baliakandi' => 'বালিয়াকান্দি',
                            'Goalandaghat' => 'গোয়ালন্দঘাট',
                            'Pangsha' => 'পাংশা',
                            'Kalukhali' => 'কালুখালী',
                        ],
                    ],
                    'Shariatpur' => [
                        'name_bn' => 'শরীয়তপুর',
                        'upazilas' => [
                            'Shariatpur Sadar' => 'শরীয়তপুর সদর',
                            'Bhedarganj' => 'ভেদরগঞ্জ',
                            'Damudya' => 'ডামুড্যা',
                            'Gosairhat' => 'গোসাইরহাট',
                            'Naria' => 'নড়িয়া',
                            'Zanjira' => 'জাজিরা',
                        ],
                    ],
                    'Tangail' => [
                        'name_bn' => 'টাঙ্গাইল',
                        'upazilas' => [
                            'Tangail Sadar' => 'টাঙ্গাইল সদর',
                            'Basail' => 'বাসাইল',
                            'Bhuapur' => 'ভূঞাপুর',
                            'Delduar' => 'দেলদুয়ার',
                            'Dhanbari' => 'ধনবাড়ী',
                            'Ghatail' => 'ঘাটাইল',
                            'Gopalpur' => 'গোপালপুর',
                            'Kalihati' => 'কালিহাতী',
                            'Madhupur' => 'মধুপুর',
                            'Mirzapur' => 'মির্জাপুর',
                            'Nagarpur' => 'নাগরপুর',
                            'Sakhipur' => 'সখীপুর',
                        ],
                    ],
                ],
            ],
            'Khulna' => [
                'code' => 'BD-D',
                'name_bn' => 'খুলনা',
                'districts' => [
                    'Bagerhat' => [
                        'name_bn' => 'বাগেরহাট',
                        'upazilas' => [
                            'Bagerhat Sadar' => 'বাগেরহাট সদর',
                            'Chitalmari' => 'চিতলমারী',
                            'Fakirhat' => 'ফকিরহাট',
                            'Kachua' => 'কচুয়া',
                            'Mollahat' => 'মোল্লাহাট',
                            'Mongla' => 'মংলা',
                            'Morrelganj' => 'মোড়েলগঞ্জ',
                            'Rampal' => 'রামপাল',
                            'Sarankhola' => 'শরণখোলা',
                        ],
                    ],
                    'Chuadanga' => [
                        'name_bn' => 'চুয়াডাঙ্গা',
                        'upazilas' => [
                            'Chuadanga Sadar' => 'চুয়াডাঙ্গা সদর',
                            'Alamdanga' => 'আলমডাঙ্গা',
                            'Damurhuda' => 'দামুড়হুদা',
                            'Jibannagar' => 'জীবননগর',
                        ],
                    ],
                    'Jashore' => [
                        'name_bn' => 'যশোর',
                        'upazilas' => [
                            'Jashore Sadar' => 'যশোর সদর',
                            'Abhaynagar' => 'অভয়নগর',
                            'Bagherpara' => 'বাঘারপাড়া',
                            'Chaugachha' => 'চৌগাছা',
                            'Jhikargachha' => 'ঝিকরগাছা',
                            'Keshabpur' => 'কেশবপুর',
                            'Manirampur' => 'মণিরামপুর',
                            'Sharsha' => 'শার্শা',
                        ],
                    ],
                    'Jhenaidah' => [
                        'name_bn' => 'ঝিনাইদহ',
                        'upazilas' => [
                            'Jhenaidah Sadar' => 'ঝিনাইদহ সদর',
                            'Harinakunda' => 'হরিণাকুণ্ডু',
                            'Kaliganj' => 'কালীগঞ্জ',
                            'Kotchandpur' => 'কোটচাঁদপুর',
                            'Maheshpur' => 'মহেশপুর',
                            'Shailkupa' => 'শৈলকুপা',
                        ],
                    ],
                    'Khulna' => [
                        'name_bn' => 'খুলনা',
                        'upazilas' => [
                            'Khulna Sadar' => 'খুলনা সদর',
                            'Batiaghata' => 'বটিয়াঘাটা',
                            'Dacope' => 'দাকোপ',
                            'Dumuria' => 'ডুমুরিয়া',
                            'Dighalia' => 'দিঘলিয়া',
                            'Koyra' => 'কয়রা',
                            'Paikgachha' => 'পাইকগাছা',
                            'Phultala' => 'ফুলতলা',
                            'Rupsa' => 'রূপসা',
                            'Terokhada' => 'তেরখাদা',
                        ],
                    ],
                    'Kushtia' => [
                        'name_bn' => 'কুষ্টিয়া',
                        'upazilas' => [
                            'Kushtia Sadar' => 'কুষ্টিয়া সদর',
                            'Bheramara' => 'ভেড়ামারা',
                            'Daulatpur' => 'দৌলতপুর',
                            'Khoksa' => 'খোকসা',
                            'Kumarkhali' => 'কুমারখালী',
                            'Mirpur' => 'মিরপুর',
                        ],
                    ],
                    'Magura' => [
                        'name_bn' => 'মাগুরা',
                        'upazilas' => [
                            'Magura Sadar' => 'মাগুরা সদর',
                            'Mohammadpur' => 'মোহাম্মদপুর',
                            'Shalikha' => 'শালিখা',
                            'Sreepur' => 'শ্রীপুর',
                        ],
                    ],
                    'Meherpur' => [
                        'name_bn' => 'মেহেরপুর',
                        'upazilas' => [
                            'Meherpur Sadar' => 'মেহেরপুর সদর',
                            'Gangni' => 'গাংনী',
                            'Mujibnagar' => 'মুজিবনগর',
                        ],
                    ],
                    'Narail' => [
                        'name_bn' => 'নড়াইল',
                        'upazilas' => [
                            'Narail Sadar' => 'নড়াইল সদর',
                            'Kalia' => 'কালিয়া',
                            'Lohagara' => 'লোহাগড়া',
                        ],
                    ],
                    'Satkhira' => [
                        'name_bn' => 'সাতক্ষীরা',
                        'upazilas' => [
                            'Satkhira Sadar' => 'সাতক্ষীরা সদর',
                            'Assasuni' => 'আশাশুনি',
                            'Debhata' => 'দেবহাটা',
                            'Kalaroa' => 'কলারোয়া',
                            'Kaliganj' => 'কালীগঞ্জ',
                            'Shyamnagar' => 'শ্যামনগর',
                            'Tala' => 'তালা',
                        ],
                    ],
                ],
            ],
            'Mymensingh' => [
                'code' => 'BD-H',
                'name_bn' => 'ময়মনসিংহ',
                'districts' => [
                    'Jamalpur' => [
                        'name_bn' => 'জামালপুর',
                        'upazilas' => [
                            'Jamalpur Sadar' => 'জামালপুর সদর',
                            'Baksiganj' => 'বকশীগঞ্জ',
                            'Dewanganj' => 'দেওয়ানগঞ্জ',
                            'Islampur' => 'ইসলামপুর',
                            'Madarganj' => 'মাদারগঞ্জ',
                            'Melandaha' => 'মেলান্দহ',
                            'Sarishabari' => 'সরিষাবাড়ী',
                        ],
                    ],
                    'Mymensingh' => [
                        'name_bn' => 'ময়মনসিংহ',
                        'upazilas' => [
                            'Mymensingh Sadar' => 'ময়মনসিংহ সদর',
                            'Bhaluka' => 'ভালুকা',
                            'Dhobaura' => 'ধোবাউরা',
                            'Fulbaria' => 'ফুলবাড়ীয়া',
                            'Gaffargaon' => 'গফরগাঁও',
                            'Gauripur' => 'গৌরীপুর',
                            'Haluaghat' => 'হালুয়াঘাট',
                            'Ishwarganj' => 'ঈশ্বরগঞ্জ',
                            'Muktagachha' => 'মুক্তাগাছা',
                            'Nandail' => 'নান্দাইল',
                            'Phulpur' => 'ফুলপুর',
                            'Tarakanda' => 'তারাকান্দা',
                            'Trishal' => 'ত্রিশাল',
                        ],
                    ],
                    'Netrokona' => [
                        'name_bn' => 'নেত্রকোণা',
                        'upazilas' => [
                            'Netrokona Sadar' => 'নেত্রকোণা সদর',
                            'Atpara' => 'আটপাড়া',
                            'Barhatta' => 'বারহাট্টা',
                            'Durgapur' => 'দুর্গাপুর',
                            'Kalmakanda' => 'কলমাকান্দা',
                            'Kendua' => 'কেন্দুয়া',
                            'Khaliajuri' => 'খালিয়াজুরী',
                            'Madan' => 'মদন',
                            'Mohanganj' => 'মোহনগঞ্জ',
                            'Purbadhala' => 'পূর্বধলা',
                        ],
                    ],
                    'Sherpur' => [
                        'name_bn' => 'শেরপুর',
                        'upazilas' => [
                            'Sherpur Sadar' => 'শেরপুর সদর',
                            'Jhenaigati' => 'ঝিনাইগাতী',
                            'Nakla' => 'নকলা',
                            'Nalitabari' => 'নালিতাবাড়ী',
                            'Sreebardi' => 'শ্রীবরদী',
                        ],
                    ],
                ],
            ],
            'Rajshahi' => [
                'code' => 'BD-E',
                'name_bn' => 'রাজশাহী',
                'districts' => [
                    'Bogura' => [
                        'name_bn' => 'বগুড়া',
                        'upazilas' => [
                            'Bogura Sadar' => 'বগুড়া সদর',
                            'Adamdighi' => 'আদমদীঘি',
                            'Dhunat' => 'ধুনট',
                            'Dhupchanchia' => 'দুপচাঁচিয়া',
                            'Gabtali' => 'গাবতলী',
                            'Kahaloo' => 'কাহালু',
                            'Nandigram' => 'নন্দীগ্রাম',
                            'Sariakandi' => 'সারিয়াকান্দি',
                            'Shajahanpur' => 'শাজাহানপুর',
                            'Sherpur' => 'শেরপুর',
                            'Shibganj' => 'শিবগঞ্জ',
                            'Sonatola' => 'সোনাতলা',
                        ],
                    ],
                    'Chapainawabganj' => [
                        'name_bn' => 'চাঁপাইনবাবগঞ্জ',
                        'upazilas' => [
                            'Chapainawabganj Sadar' => 'চাঁপাইনবাবগঞ্জ সদর',
                            'Bholahat' => 'ভোলাহাট',
                            'Gomastapur' => 'গোমস্তাপুর',
                            'Nachole' => 'নাচোল',
                            'Shibganj' => 'শিবগঞ্জ',
                        ],
                    ],
                    'Joypurhat' => [
                        'name_bn' => 'জয়পুরহাট',
                        'upazilas' => [
                            'Joypurhat Sadar' => 'জয়পুরহাট সদর',
                            'Akkelpur' => 'আক্কেলপুর',
                            'Kalai' => 'কালাই',
                            'Khetlal' => 'খেতলাল',
                            'Panchbibi' => 'পাঁচবিবি',
                        ],
                    ],
                    'Naogaon' => [
                        'name_bn' => 'নওগাঁ',
                        'upazilas' => [
                            'Naogaon Sadar' => 'নওগাঁ সদর',
                            'Atrai' => 'আত্রাই',
                            'Badalgachhi' => 'বদলগাছী',
                            'Dhamoirhat' => 'ধামইরহাট',
                            'Manda' => 'মান্দা',
                            'Mahadevpur' => 'মহাদেবপুর',
                            'Niamatpur' => 'নিয়ামতপুর',
                            'Patnitala' => 'পত্নীতলা',
                            'Porsha' => 'পোরশা',
                            'Raninagar' => 'রাণীনগর',
                            'Sapahar' => 'সাপাহার',
                        ],
                    ],
                    'Natore' => [
                        'name_bn' => 'নাটোর',
                        'upazilas' => [
                            'Natore Sadar' => 'নাটোর সদর',
                            'Bagatipara' => 'বাগাতিপাড়া',
                            'Baraigram' => 'বড়াইগ্রাম',
                            'Gurudaspur' => 'গুরুদাসপুর',
                            'Lalpur' => 'লালপুর',
                            'Naldanga' => 'নলডাঙ্গা',
                            'Singra' => 'সিংড়া',
                        ],
                    ],
                    'Pabna' => [
                        'name_bn' => 'পাবনা',
                        'upazilas' => [
                            'Pabna Sadar' => 'পাবনা সদর',
                            'Atgharia' => 'আটঘরিয়া',
                            'Bera' => 'বেড়া',
                            'Bhangura' => 'ভাঙ্গুড়া',
                            'Chatmohar' => 'চাটমোহর',
                            'Faridpur' => 'ফরিদপুর',
                            'Ishwardi' => 'ঈশ্বরদী',
                            'Santhia' => 'সাঁথিয়া',
                            'Sujanagar' => 'সুজানগর',
                        ],
                    ],
                    'Rajshahi' => [
                        'name_bn' => 'রাজশাহী',
                        'upazilas' => [
                            'Bagha' => 'বাঘা',
                            'Bagmara' => 'বাগমারা',
                            'Charghat' => 'চারঘাট',
                            'Durgapur' => 'দুর্গাপুর',
                            'Godagari' => 'গোদাগাড়ী',
                            'Mohanpur' => 'মোহনপুর',
                            'Paba' => 'পবা',
                            'Puthia' => 'পুঠিয়া',
                            'Tanore' => 'তানোর',
                        ],
                    ],
                    'Sirajganj' => [
                        'name_bn' => 'সিরাজগঞ্জ',
                        'upazilas' => [
                            'Sirajganj Sadar' => 'সিরাজগঞ্জ সদর',
                            'Belkuchi' => 'বেলকুচি',
                            'Chauhali' => 'চৌহালী',
                            'Kamarkhanda' => 'কামারখন্দ',
                            'Kazipur' => 'কাজীপুর',
                            'Raiganj' => 'রায়গঞ্জ',
                            'Shahjadpur' => 'শাহজাদপুর',
                            'Tarash' => 'তাড়াশ',
                            'Ullapara' => 'উল্লাপাড়া',
                        ],
                    ],
                ],
            ],
            'Rangpur' => [
                'code' => 'BD-F',
                'name_bn' => 'রংপুর',
                'districts' => [
                    'Dinajpur' => [
                        'name_bn' => 'দিনাজপুর',
                        'upazilas' => [
                            'Dinajpur Sadar' => 'দিনাজপুর সদর',
                            'Birampur' => 'বিরামপুর',
                            'Birganj' => 'বীরগঞ্জ',
                            'Biral' => 'বিরল',
                            'Bochaganj' => 'বোচাগঞ্জ',
                            'Chirirbandar' => 'চিরিরবন্দর',
                            'Phulbari' => 'ফুলবাড়ী',
                            'Ghoraghat' => 'ঘোড়াঘাট',
                            'Hakimpur' => 'হাকিমপুর',
                            'Kaharole' => 'কাহারোল',
                            'Khansama' => 'খানসামা',
                            'Nawabganj' => 'নবাবগঞ্জ',
                            'Parbatipur' => 'পার্বতীপুর',
                        ],
                    ],
                    'Gaibandha' => [
                        'name_bn' => 'গাইবান্ধা',
                        'upazilas' => [
                            'Gaibandha Sadar' => 'গাইবান্ধা সদর',
                            'Fulchhari' => 'ফুলছড়ি',
                            'Gobindaganj' => 'গোবিন্দগঞ্জ',
                            'Palashbari' => 'পলাশবাড়ী',
                            'Sadullapur' => 'সাদুল্লাপুর',
                            'Saghata' => 'সাঘাটা',
                            'Sundarganj' => 'সুন্দরগঞ্জ',
                        ],
                    ],
                    'Kurigram' => [
                        'name_bn' => 'কুড়িগ্রাম',
                        'upazilas' => [
                            'Kurigram Sadar' => 'কুড়িগ্রাম সদর',
                            'Bhurungamari' => 'ভুরুঙ্গামারী',
                            'Char Rajibpur' => 'চর রাজিবপুর',
                            'Chilmari' => 'চিলমারী',
                            'Phulbari' => 'ফুলবাড়ী',
                            'Nageshwari' => 'নাগেশ্বরী',
                            'Rajarhat' => 'রাজারহাট',
                            'Raumari' => 'রৌমারী',
                            'Ulipur' => 'উলিপুর',
                        ],
                    ],
                    'Lalmonirhat' => [
                        'name_bn' => 'লালমনিরহাট',
                        'upazilas' => [
                            'Lalmonirhat Sadar' => 'লালমনিরহাট সদর',
                            'Aditmari' => 'আদিতমারী',
                            'Hatibandha' => 'হাতীবান্ধা',
                            'Kaliganj' => 'কালীগঞ্জ',
                            'Patgram' => 'পাটগ্রাম',
                        ],
                    ],
                    'Nilphamari' => [
                        'name_bn' => 'নীলফামারী',
                        'upazilas' => [
                            'Nilphamari Sadar' => 'নীলফামারী সদর',
                            'Dimla' => 'ডিমলা',
                            'Domar' => 'ডোমার',
                            'Jaldhaka' => 'জলঢাকা',
                            'Kishoreganj' => 'কিশোরগঞ্জ',
                            'Saidpur' => 'সৈয়দপুর',
                        ],
                    ],
                    'Panchagarh' => [
                        'name_bn' => 'পঞ্চগড়',
                        'upazilas' => [
                            'Panchagarh Sadar' => 'পঞ্চগড় সদর',
                            'Atwari' => 'আটোয়ারী',
                            'Boda' => 'বোদা',
                            'Debiganj' => 'দেবীগঞ্জ',
                            'Tetulia' => 'তেতুলিয়া',
                        ],
                    ],
                    'Rangpur' => [
                        'name_bn' => 'রংপুর',
                        'upazilas' => [
                            'Rangpur Sadar' => 'রংপুর সদর',
                            'Badarganj' => 'বদরগঞ্জ',
                            'Gangachara' => 'গঙ্গাচড়া',
                            'Kaunia' => 'কাউনিয়া',
                            'Mithapukur' => 'মিঠাপুকুর',
                            'Pirgachha' => 'পীরগাছা',
                            'Pirganj' => 'পীরগঞ্জ',
                            'Taraganj' => 'তারাগঞ্জ',
                        ],
                    ],
                    'Thakurgaon' => [
                        'name_bn' => 'ঠাকুরগাঁও',
                        'upazilas' => [
                            'Thakurgaon Sadar' => 'ঠাকুরগাঁও সদর',
                            'Baliadangi' => 'বালিয়াডাঙ্গী',
                            'Haripur' => 'হরিপুর',
                            'Pirganj' => 'পীরগঞ্জ',
                            'Ranisankail' => 'রাণীশংকৈল',
                        ],
                    ],
                ],
            ],
            'Sylhet' => [
                'code' => 'BD-G',
                'name_bn' => 'সিলেট',
                'districts' => [
                    'Habiganj' => [
                        'name_bn' => 'হবিগঞ্জ',
                        'upazilas' => [
                            'Habiganj Sadar' => 'হবিগঞ্জ সদর',
                            'Ajmiriganj' => 'আজমিরীগঞ্জ',
                            'Bahubal' => 'বাহুবল',
                            'Baniyachong' => 'বানিয়াচং',
                            'Chunarughat' => 'চুনারুঘাট',
                            'Lakhai' => 'লাখাই',
                            'Madhabpur' => 'মাধবপুর',
                            'Nabiganj' => 'নবীগঞ্জ',
                            'Sayestaganj' => 'শায়েস্তাগঞ্জ',
                        ],
                    ],
                    'Moulvibazar' => [
                        'name_bn' => 'মৌলভীবাজার',
                        'upazilas' => [
                            'Moulvibazar Sadar' => 'মৌলভীবাজার সদর',
                            'Barlekha' => 'বড়লেখা',
                            'Juri' => 'জুড়ী',
                            'Kamalganj' => 'কমলগঞ্জ',
                            'Kulaura' => 'কুলাউড়া',
                            'Rajnagar' => 'রাজনগর',
                            'Sreemangal' => 'শ্রীমঙ্গল',
                        ],
                    ],
                    'Sunamganj' => [
                        'name_bn' => 'সুনামগঞ্জ',
                        'upazilas' => [
                            'Sunamganj Sadar' => 'সুনামগঞ্জ সদর',
                            'Bishwamvarpur' => 'বিশ্বম্ভরপুর',
                            'Chhatak' => 'ছাতক',
                            'Derai' => 'দিরাই',
                            'Dharampasha' => 'ধর্মপাশা',
                            'Dowarabazar' => 'দোয়ারাবাজার',
                            'Jagannathpur' => 'জগন্নাথপুর',
                            'Jamalganj' => 'জামালগঞ্জ',
                            'Sulla' => 'সুল্লা',
                            'Tahirpur' => 'তাহিরপুর',
                            'Madhyanagar' => 'মধ্যনগর',
                        ],
                    ],
                    'Sylhet' => [
                        'name_bn' => 'সিলেট',
                        'upazilas' => [
                            'Sylhet Sadar' => 'সিলেট সদর',
                            'Balaganj' => 'বালাগঞ্জ',
                            'Beanibazar' => 'বিয়ানীবাজার',
                            'Bishwanath' => 'বিশ্বনাথ',
                            'Companiganj' => 'কোম্পানীগঞ্জ',
                            'Dakshin Surma' => 'দক্ষিণ সুরমা',
                            'Fenchuganj' => 'ফেঞ্চুগঞ্জ',
                            'Golapganj' => 'গোলাপগঞ্জ',
                            'Gowainghat' => 'গোয়াইনঘাট',
                            'Jaintiapur' => 'জৈন্তাপুর',
                            'Kanaighat' => 'কানাইঘাট',
                            'Osmani Nagar' => 'ওসমানী নগর',
                            'Zakiganj' => 'জকিগঞ্জ',
                        ],
                    ],
                ],
            ],
        ];
    }
}
