@extends('layouts.app')

@section('title', 'Privacy Policy | BestUpSkill')
@section('meta_description', 'Learn how BestUpSkill collects, uses, and protects your personal information when you use our platform.')

@section('content')
<section class="max-w-4xl mx-auto px-6 py-16">
    <h1 class="text-3xl sm:text-4xl font-bold text-gray-900 dark:text-white mb-6">
        Privacy Policy
    </h1>

    <p class="text-gray-600 dark:text-gray-400 mb-8">
        Last updated: {{ now()->format('F d, Y') }}
    </p>

    <div class="space-y-8 text-gray-700 dark:text-gray-300 leading-relaxed">
        <p>
            At <strong>BestUpSkill</strong>, your privacy is important to us. This Privacy Policy explains how we collect, use, and protect your personal information when you visit or interact with our website and services.
        </p>

        <div>
            <h2 class="text-xl font-semibold text-gray-900 dark:text-white mb-2">1. Information We Collect</h2>
            <p>
                We collect information that you provide directly to us, such as when you create an account, sign up for our newsletter, or contact support. We may also collect limited technical data such as your browser type, IP address, and pages visited.
            </p>
        </div>

        <div>
            <h2 class="text-xl font-semibold text-gray-900 dark:text-white mb-2">2. How We Use Your Information</h2>
            <p>
                We use the information we collect to provide, improve, and personalize our learning services, send updates, respond to inquiries, and ensure platform security.
            </p>
        </div>

        <div>
            <h2 class="text-xl font-semibold text-gray-900 dark:text-white mb-2">3. Cookies and Tracking</h2>
            <p>
                Our website may use cookies to enhance your browsing experience. You can adjust your browser settings to disable cookies, but this may affect some features of the website.
            </p>
        </div>

        <div>
            <h2 class="text-xl font-semibold text-gray-900 dark:text-white mb-2">4. Data Security</h2>
            <p>
                We implement appropriate security measures to protect your personal data against unauthorized access, alteration, or disclosure. However, no online system is completely secure, and we cannot guarantee absolute safety.
            </p>
        </div>

        <div>
            <h2 class="text-xl font-semibold text-gray-900 dark:text-white mb-2">5. Sharing Your Information</h2>
            <p>
                We do not sell or trade your personal information. We may share limited data with trusted third-party service providers who help us operate our platform, always under strict confidentiality obligations.
            </p>
        </div>

        <div>
            <h2 class="text-xl font-semibold text-gray-900 dark:text-white mb-2">6. Your Rights</h2>
            <p>
                You have the right to access, update, or delete your personal information. To exercise these rights, please contact us using the details below.
            </p>
        </div>

        <div>
            <h2 class="text-xl font-semibold text-gray-900 dark:text-white mb-2">7. Changes to This Policy</h2>
            <p>
                We may update this Privacy Policy periodically. Any changes will be posted on this page with an updated revision date.
            </p>
        </div>

        <div>
            <h2 class="text-xl font-semibold text-gray-900 dark:text-white mb-2">8. Contact Us</h2>
            <p>
                If you have any questions or concerns about this Privacy Policy, please contact us at:
                <br>
                <a href="mailto:support@bestupskill.com" class="text-teal-600 dark:text-teal-400 hover:underline">
                    support@bestupskill.com
                </a>
            </p>
        </div>
    </div>
</section>
@endsection