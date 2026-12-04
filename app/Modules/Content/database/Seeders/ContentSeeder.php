<?php

declare(strict_types=1);

namespace App\Modules\Content\Database\Seeders;

use App\Modules\Content\Models\ContentArticle;
use App\Modules\Content\Models\ContentCategory;
use Illuminate\Database\Seeder;

class ContentSeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            [
                'slug' => 'fraud-basics',
                'name_bn' => 'প্রতারণার মূল বিষয়',
                'name_en' => 'Fraud basics',
                'description_bn' => 'সাধারণ প্রতারণার ধরন, সতর্কতার লক্ষণ এবং নিরাপদ অভ্যাস।',
                'description_en' => 'Common fraud patterns, warning signs, and safer habits.',
                'sort_order' => 10,
            ],
            [
                'slug' => 'victim-help',
                'name_bn' => 'ভুক্তভোগীর সহায়তা',
                'name_en' => 'Victim help',
                'description_bn' => 'টাকা হারানোর পরে কী করবেন এবং কোথায় সহায়তা পাবেন।',
                'description_en' => 'What to do after losing money and where to find support.',
                'sort_order' => 20,
            ],
            [
                'slug' => 'digital-safety',
                'name_bn' => 'ডিজিটাল নিরাপত্তা',
                'name_en' => 'Digital safety',
                'description_bn' => 'অ্যাকাউন্ট, পাসওয়ার্ড এবং ব্যক্তিগত তথ্য সুরক্ষার ব্যবহারিক পরামর্শ।',
                'description_en' => 'Practical advice for protecting accounts, passwords, and personal data.',
                'sort_order' => 30,
            ],
        ];

        foreach ($categories as $category) {
            ContentCategory::query()->updateOrCreate(
                ['slug' => $category['slug']],
                $category + ['is_active' => true],
            );
        }

        $categoriesBySlug = ContentCategory::query()->pluck('id', 'slug');

        $articles = [
            [
                'category' => 'fraud-basics',
                'slug' => 'spot-a-fake-payment-request',
                'title_bn' => 'ভুয়া পেমেন্ট অনুরোধ চেনার উপায়',
                'title_en' => 'How to spot a fake payment request',
                'summary_bn' => 'টাকা পাঠানোর আগে যাচাই করার সহজ ধাপগুলো জানুন।',
                'summary_en' => 'Simple checks to run before sending money to anyone.',
                'body_bn' => "প্রতারণাকারীরা প্রায়ই পরিচিত ব্যক্তি, প্রতিষ্ঠান বা সরকারি কর্মকর্তা পরিচয় দিয়ে টাকা চায়।\n\n১. অপরিচিত নম্বর থেকে আসা লিংকে ক্লিক করবেন না।\n২. টাকা পাঠানোর আগে অন্য একটি পরিচিত চ্যানেলে ব্যক্তিকে যাচাই করুন।\n৩. অগ্রিম ফি, কুরিয়ার চার্জ বা “লটারি ফি” চাইলে সতর্ক হন।\n৪. কেউ পিন, ওটিপি বা পাসওয়ার্ড চাইলে কখনও দেবেন না।\n\nসন্দেহ হলে টাকা পাঠানো বন্ধ করুন এবং আমাদের নম্বর যাচাইয়ের সুবিধা ব্যবহার করুন।",
                'body_en' => "Fraudsters often pose as someone you know, an institution, or a government official to request money.\n\n1. Do not click links from unknown numbers.\n2. Verify the person through another known channel before paying.\n3. Be cautious when asked for advance fees, courier charges, or “lottery fees”.\n4. Never share your PIN, OTP, or password with anyone.\n\nIf in doubt, stop the payment and use our number lookup tool.",
            ],
            [
                'category' => 'fraud-basics',
                'slug' => 'mobile-financial-service-safety',
                'title_bn' => 'মোবাইল আর্থিক সেবায় নিরাপত্তা',
                'title_en' => 'Staying safe with mobile financial services',
                'summary_bn' => 'বিকাশ, নগদ বা রকেট ব্যবহারের সময় ঝুঁকি কমানোর উপায়।',
                'summary_en' => 'Ways to reduce risk when using bKash, Nagad, or Rocket.',
                'body_bn' => "মোবাইল আর্থিক সেবা ব্যবহারের সময় নিজের নম্বর ও পিন গোপন রাখুন।\n\n• অফিসিয়াল অ্যাপ বা *247# এর মতো পরিচিত চ্যানেল ব্যবহার করুন।\n• লেনদেনের পর এসএমএস নোটিশ যাচাই করুন।\n• এজেন্টের কাছে পিন বলবেন না; নিজে টাইপ করুন।\n• অপরিচিত কেউ “ক্যাশ আউট সমস্যা” বলে নতুন নম্বরে টাকা পাঠাতে বললে সতর্ক হন।\n\nপ্রতারণার শিকার হলে দ্রুত প্রদানকারীর হটলাইন ও ৯৯৯-এ যোগাযোগ করুন।",
                'body_en' => "Keep your number and PIN private when using mobile financial services.\n\n• Use official apps or familiar channels such as *247#.\n• Check the SMS confirmation after every transaction.\n• Never tell an agent your PIN; type it yourself.\n• Be wary when someone claims a “cash-out problem” and asks you to send money to a new number.\n\nIf you are defrauded, contact your provider’s hotline and 999 immediately.",
            ],
            [
                'category' => 'victim-help',
                'slug' => 'what-to-do-after-fraud',
                'title_bn' => 'প্রতারণার শিকার হলে কী করবেন',
                'title_en' => 'What to do after a fraud incident',
                'summary_bn' => 'প্রমাণ সংরক্ষণ, অভিযোগ করা এবং সহায়তা পাওয়ার ধাপ।',
                'summary_en' => 'Steps to preserve evidence, report the incident, and get support.',
                'body_bn' => "দ্রুত পদক্ষেপ নিলে ক্ষতি কমানো যায়।\n\n১. লেনদেন, এসএমএস, স্ক্রিনশট ও প্রতারকের নম্বর সংরক্ষণ করুন।\n২. ব্যাংক বা মোবাইল আর্থিক সেবা প্রদানকারীকে দ্রুত জানান।\n৩. জাতীয় জরুরি সেবা ৯৯৯-এ যোগাযোগ করুন।\n৪. আমাদের প্ল্যাটফর্মে ঘটনা রিপোর্ট করুন। সম্পূর্ণ নম্বর ও প্রমাণ শুধুমাত্র অনুমোদিত কর্মীরা দেখতে পান।\n\nনিজেকে দোষারোপ করবেন না। প্রতারকরা পেশাদার এবং অনেককে একই কৌশলে বিভ্রান্ত করে।",
                'body_en' => "Fast action can reduce the damage.\n\n1. Preserve transactions, SMS messages, screenshots, and the fraudster’s number.\n2. Notify your bank or mobile financial service provider immediately.\n3. Contact the National Emergency Service at 999.\n4. Report the incident on our platform. Full numbers and evidence are visible only to authorised staff.\n\nDo not blame yourself. Fraudsters are professionals and mislead many people with the same tactics.",
            ],
            [
                'category' => 'digital-safety',
                'slug' => 'protect-your-accounts',
                'title_bn' => 'আপনার অ্যাকাউন্ট সুরক্ষিত রাখুন',
                'title_en' => 'Protect your accounts',
                'summary_bn' => 'শক্তিশালী পাসওয়ার্ড এবং দুই-ধাপ যাচাইয়ের ব্যবহারিক নিয়ম।',
                'summary_en' => 'Practical rules for strong passwords and two-step verification.',
                'body_bn' => "একই পাসওয়ার্ড একাধিক জায়গায় ব্যবহার করবেন না।\n\n• প্রতিটি গুরুত্বপূর্ণ অ্যাকাউন্টের জন্য আলাদা পাসওয়ার্ড রাখুন।\n• দীর্ঘ পাসফ্রেজ ব্যবহার করুন এবং পাসওয়ার্ড ম্যানেজার বিবেচনা করুন।\n• সম্ভব হলে দুই-ধাপ যাচাই চালু করুন।\n• অপরিচিত ডিভাইসে লগইন করার পর সেশন বন্ধ করুন।\n• কেউ “অ্যাকাউন্ট যাচাই” বলে ওটিপি চাইলে তা প্রতারণা।\n\nনিয়মিত অ্যাকাউন্টের লগইন ইতিহাস পরীক্ষা করুন।",
                'body_en' => "Do not reuse the same password across services.\n\n• Use a unique password for every important account.\n• Prefer long passphrases and consider a password manager.\n• Enable two-step verification where available.\n• Sign out of sessions after using an unfamiliar device.\n• Anyone asking for an OTP to “verify your account” is likely a fraudster.\n\nReview your account login history regularly.",
            ],
        ];

        foreach ($articles as $article) {
            ContentArticle::query()->updateOrCreate(
                ['slug' => $article['slug']],
                [
                    'category_id' => $categoriesBySlug[$article['category']] ?? null,
                    'status' => ContentArticle::STATUS_PUBLISHED,
                    'title_bn' => $article['title_bn'],
                    'title_en' => $article['title_en'],
                    'summary_bn' => $article['summary_bn'],
                    'summary_en' => $article['summary_en'],
                    'body_bn' => $article['body_bn'],
                    'body_en' => $article['body_en'],
                    'published_at' => now(),
                ],
            );
        }
    }
}
