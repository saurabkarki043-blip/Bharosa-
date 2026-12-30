@extends('layouts.app')
@section('title', 'Operator Registration')
@section('body_class', 'register-page')
@section('auth_layout', 'true')

@section('content')
<div class="register-shell">
    <aside class="register-aside">
        <a class="auth-brand" href="{{ route('home') }}" aria-label="BHAROSA home">
            <img class="brand-logo" src="{{ asset('images/logo.png') }}" alt="" width="43" height="43">
            <span class="brand-copy"><strong>BHAROSA</strong><small>TRAVEL SAFE</small></span>
        </a>
        <div class="register-aside-content">
            <span class="eyebrow eyebrow-light">Operator application</span>
            <h1>Join Nepal's trusted travel network.</h1>
            <p>Build transparency, prepare stronger teams and give tourists greater confidence.</p>
            <ol class="registration-steps">
                <li class="active"><span>1</span><div><strong>Submit application</strong><small>Company and license details</small></div></li>
                <li><span>2</span><div><strong>Document review</strong><small>Verification by BHAROSA</small></div></li>
                <li><span>3</span><div><strong>Account approval</strong><small>Invitation to the platform</small></div></li>
            </ol>
        </div>
        <a class="register-back" href="{{ route('home') }}"><i class="bi bi-arrow-left"></i> Back to home</a>
    </aside>
    <section class="register-main">
        <div class="register-form-wrap">
            <div class="register-heading">
                <span class="eyebrow">Create an operator account</span>
                <h1>Register your company</h1>
                <p>Provide your business information for verification review.</p>
            </div>
            <div class="notice-box"><i class="bi bi-shield-check"></i><p><strong>Verification required</strong>Operator accounts require verification and approval before accessing the platform.</p></div>
            <form id="registerForm" novalidate>
                <div class="row g-3">
                    <div class="col-md-6">
                        <label for="companyName" class="form-label">Company / Operator Name</label>
                        <input type="text" class="form-control" id="companyName" required>
                        <div class="invalid-feedback">Enter your company name.</div>
                    </div>
                    <div class="col-md-6">
                        <label for="contactPerson" class="form-label">Contact Person</label>
                        <input type="text" class="form-control" id="contactPerson" required>
                        <div class="invalid-feedback">Enter a contact person.</div>
                    </div>
                    <div class="col-md-6">
                        <label for="registerEmail" class="form-label">Email Address</label>
                        <input type="email" class="form-control" id="registerEmail" placeholder="name@company.com" required>
                        <div class="invalid-feedback">Enter a valid email address.</div>
                    </div>
                    <div class="col-md-6">
                        <label for="phoneNumber" class="form-label">Phone Number</label>
                        <input type="tel" class="form-control" id="phoneNumber" placeholder="+977" required>
                        <div class="invalid-feedback">Enter a phone number.</div>
                    </div>
                    <div class="col-md-6">
                        <label for="businessAddress" class="form-label">Business Address</label>
                        <input type="text" class="form-control" id="businessAddress" required>
                        <div class="invalid-feedback">Enter the business address.</div>
                    </div>
                    <div class="col-md-6">
                        <label for="registrationNumber" class="form-label">Registration Number</label>
                        <input type="text" class="form-control" id="registrationNumber" required>
                        <div class="invalid-feedback">Enter the registration number.</div>
                    </div>
                    <div class="col-md-6">
                        <label for="registerPassword" class="form-label">Password</label>
                        <div class="input-with-icon password-input">
                            <i class="bi bi-lock"></i>
                            <input type="password" class="form-control" id="registerPassword" minlength="8" required>
                            <button type="button" class="password-toggle" data-password-target="registerPassword" aria-label="Show password"><i class="bi bi-eye"></i></button>
                        </div>
                        <div class="invalid-feedback">Use at least 8 characters.</div>
                    </div>
                    <div class="col-md-6">
                        <label for="confirmPassword" class="form-label">Confirm Password</label>
                        <div class="input-with-icon password-input">
                            <i class="bi bi-lock"></i>
                            <input type="password" class="form-control" id="confirmPassword" required>
                            <button type="button" class="password-toggle" data-password-target="confirmPassword" aria-label="Show password"><i class="bi bi-eye"></i></button>
                        </div>
                        <div class="invalid-feedback" id="confirmPasswordFeedback">Passwords must match.</div>
                    </div>
                    <div class="col-12">
                        <label class="form-label">Upload Registration Document</label>
                        <label class="upload-zone" for="registrationDocument">
                            <input type="file" id="registrationDocument" accept=".pdf,.jpg,.jpeg,.png" required>
                            <i class="bi bi-cloud-arrow-up"></i>
                            <span><strong id="uploadTitle">Choose a document or drag it here</strong><small id="uploadDetail">PDF, JPG or PNG, up to 10 MB</small></span>
                        </label>
                        <div class="invalid-feedback">Upload a registration document.</div>
                    </div>
                    <div class="col-12">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="termsAgreement" required>
                            <label class="form-check-label" for="termsAgreement">I agree to the Terms and Conditions and Verification Policy</label>
                            <div class="invalid-feedback">You must agree before submitting.</div>
                        </div>
                    </div>
                </div>
                <button type="submit" class="btn btn-primary register-submit">Submit Registration <i class="bi bi-arrow-right"></i></button>
            </form>
            <p class="auth-register">Already have an account? <a href="{{ route('login') }}">Login</a></p>
            <div class="invitation-note">
                <i class="bi bi-envelope-paper"></i>
                <div><strong>Staff and tourist access</strong><p>Staff and tourists receive their accounts or access through operator invitations. Public tourist booking and unrestricted staff registration are not available.</p></div>
            </div>
        </div>
    </section>
</div>
@endsection
