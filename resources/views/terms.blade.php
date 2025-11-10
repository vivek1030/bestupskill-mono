@extends('layouts.app')

@section('title', 'Terms and Conditions | BestUpSkill')
@section('meta_description', 'Read the terms and conditions for using BestUpSkill — our commitments, your rights, and responsibilities.')

@section('content')
<section class="max-w-4xl mx-auto px-6 py-16">
    <h1 class="text-3xl sm:text-4xl font-bold text-gray-900 dark:text-white mb-6">
        Terms and Conditions
    </h1>

    <p class="text-gray-600 dark:text-gray-400 mb-8">
        Last updated: {{ now()->format('F d, Y') }}
    </p>

    <div class="space-y-8 text-gray-700 dark:text-gray-300 leading-relaxed">
        <p>
            Welcome to <strong>BestUpSkill</strong>. By accessing or using our website, tutorials, or related services, you agree to the following terms and conditions. Please read them carefully.
        </p>

        <div>
            <h2 class="text-xl font-semibold text-gray-900 dark:text-white mb-2">1. Use of Our Platform</h2>
            <p>
                You agree to use BestUpSkill for educational and lawful purposes only. You must not use this website in any way that causes damage, or may cause impairment of access or availability.
            </p>
        </div>

        <div>
            <h2 class="text-xl font-semibold text-gray-900 dark:text-white mb-2">2. Accounts and Security</h2>
            <p>
                When you create an account with us, you are responsible for maintaining the confidentiality of your credentials. You agree to notify us immediately if you suspect unauthorized use of your account.
            </p>
        </div>

        <div>
            <h2 class="text-xl font-semibold text-gray-900 dark:text-white mb-2">3. Content Ownership</h2>
            <p>
                All learning materials, tutorials, and resources provided on BestUpSkill are protected by copyright. You may not reproduce, distribute, or republish any content without prior written permission.
            </p>
        </div>

        <div>
            <h2 class="text-xl font-semibold text-gray-900 dark:text-white mb-2">4. Limitation of Liability</h2>
            <p>
                We do our best to ensure the accuracy of our content, but BestUpSkill is not liable for any errors, inaccuracies, or damages that result from the use of our platform or materials.
            </p>
        </div>

        <div>
            <h2 class="text-xl font-semibold text-gray-900 dark:text-white mb-2">5. Updates to Terms</h2>
            <p>
                We may update these terms from time to time. Continued use of the platform after such updates constitutes your acceptance of the revised terms.
            </p>
        </div>

        <div>
            <h2 class="text-xl font-semibold text-gray-900 dark:text-white mb-2">6. Contact Us</h2>
            <p>
                If you have any questions about these Terms and Conditions, you can contact us at:
                <br>
                <a href="mailto:support@bestupskill.com" class="text-teal-600 dark:text-teal-400 hover:underline">
                    support@bestupskill.com
                </a>
            </p>
        </div>
    </div>
</section>
@endsection