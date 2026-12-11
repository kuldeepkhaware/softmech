
@extends('layouts.app')

@section('title', 'Careers | Submit Your Resume | Softmech India Pvt. Ltd.')

@section('content')

<style>
/* ==========================================
   SOFTMECH PREMIUM CAREERS APPLICATION
========================================== */

.careers-page {
    --cp: #263b80;
    --cp2: #4B4099;
    --ca: #f2a900;
    --ct: #394968;
    --muted: #8791a7;
    font-family: inherit;
    overflow: hidden;
    color: var(--ct);
}

.careers-page * {
    box-sizing: border-box;
}

/* HERO */

.career-hero {
    position: relative;
    isolation: isolate;
    overflow: hidden;
    min-height: 190px;
    padding: 34px 0 38px;
    display: flex;
    align-items: center;
    background: linear-gradient(
        115deg,
        #17265e,
        #263b80 55%,
        #51459c
    );
}

.career-hero h1 {
    font-size: clamp(36px, 4.5vw, 54px);
    line-height: 1.12;
    margin-bottom: 16px;
}

.career-hero p {
    font-size: 15px;
    line-height: 1.75;
}

.cp-hero-bottom {
    margin-top: 22px;
}

@media(max-width:767px) {
    .career-hero {
        min-height: 155px;
        padding: 28px 0 32px;
    }
    .career-hero-content {
        max-width: 100%;
    }
    .cp-resume-visual {
        display: none;
    }
}
.cp-orb {
    position: absolute;
    border-radius: 50%;
    pointer-events: none;
    background: rgba(255,255,255,.08);
    filter: blur(1px);
    animation: cpFloat 7s ease-in-out infinite;
}

.cp-orb.one {
    width: 85px;
    height: 85px;
    right: 18%;
    top: 20%;
}

.cp-orb.two {
    width: 45px;
    height: 45px;
    right: 35%;
    bottom: 20%;
    animation-delay: -3s;
}

.cp-orb.three {
    width: 25px;
    height: 25px;
    left: 48%;
    top: 15%;
    background: rgba(242,169,0,.5);
    animation-delay: -1s;
}

.career-hero-content {
    position: relative;
    z-index: 3;
    max-width: 58%;
    animation: cpFadeUp .9s ease both;
}

/* Animated resume preview in the hero */
.cp-resume-visual {
    position: absolute;
    z-index: 2;
    width: 315px;
    height: 166px;
    right: max(7%, calc((100vw - 1140px) / 2));
    top: 50%;
    transform: translateY(-50%) perspective(900px) rotateY(-9deg) rotateX(2deg);
    padding: 13px 16px;
    border: 1px solid rgba(255,255,255,.35);
    border-radius: 11px;
    background: linear-gradient(145deg,rgba(255,255,255,.98),rgba(239,243,255,.94));
    box-shadow: 0 18px 45px rgba(7,15,55,.28);
    color: #263b80;
    animation: cpResumeHover 5s ease-in-out infinite;
}
.cp-resume-top {
    display: flex;
    align-items: center;
    gap: 9px;
    padding-bottom: 8px;
    border-bottom: 1px solid #e4e8f3;
}
.cp-resume-avatar {
    width: 27px;
    height: 27px;
    border-radius: 50%;
    background: linear-gradient(135deg,#263b80,#7668c7);
    color: #fff;
    display: grid;
    place-items: center;
    font-size: 11px;
}
.cp-resume-name {
    font-size: 10px;
    font-weight: 800;
    line-height: 1.2;
}
.cp-resume-role {
    color: #8791a7;
    font-size: 8px;
    margin-top: 2px;
}
.cp-resume-tag {
    margin-left: auto;
    font-size: 7px;
    font-weight: 800;
    letter-spacing: .8px;
    color: #d99500;
    border: 1px solid #f2d58d;
    border-radius: 20px;
    padding: 4px 7px;
}
.cp-resume-body {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 12px;
    padding-top: 10px;
}
.cp-resume-label {
    font-size: 7px;
    font-weight: 800;
    color: #4B4099;
    letter-spacing: .7px;
    margin-bottom: 6px;
}
.cp-type-line {
    height: 5px;
    width: 100%;
    margin: 5px 0;
    border-radius: 5px;
    background: #dfe4f1;
    transform-origin: left;
    animation: cpTypeLine 4.8s steps(24,end) infinite;
}
.cp-type-line.short { width: 62%; animation-delay: .35s; }
.cp-type-line.mid { width: 82%; animation-delay: .7s; }
.cp-type-line.gold { width: 48%; background: #f3d58b; animation-delay: 1.05s; }
.cp-resume-cursor {
    display: inline-block;
    width: 2px;
    height: 10px;
    margin-left: 2px;
    vertical-align: -2px;
    background: #d99500;
    animation: cpCursor .8s steps(2,start) infinite;
}
.cp-resume-progress {
    position: absolute;
    left: 16px;
    right: 16px;
    bottom: 10px;
    height: 3px;
    border-radius: 5px;
    overflow: hidden;
    background: #e8ebf4;
}
.cp-resume-progress:after {
    content: "";
    display: block;
    width: 0;
    height: 100%;
    background: linear-gradient(90deg,#263b80,#f2a900);
    animation: cpResumeProgress 4.8s ease-in-out infinite;
}
@keyframes cpTypeLine {
    0%, 8% { transform: scaleX(0); opacity: .35; }
    35%, 78% { transform: scaleX(1); opacity: 1; }
    92%, 100% { transform: scaleX(0); opacity: .35; }
}
@keyframes cpCursor { to { opacity: 0; } }
@keyframes cpResumeProgress {
    0%, 8% { width: 0; }
    75%, 90% { width: 100%; }
    100% { width: 0; }
}
@keyframes cpResumeHover {
    0%,100% { margin-top: 0; }
    50% { margin-top: -6px; }
}

.cp-eyebrow {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    color: #ffd36b;
    font-size: 12px;
    font-weight: 800;
    letter-spacing: 2px;
    text-transform: uppercase;
    margin-bottom: 12px;
}

.cp-eyebrow:before {
    content: "";
    width: 28px;
    height: 2px;
    background: var(--ca);
}

.career-hero h1 {
    color: #fff;
    font-size: clamp(30px,4vw,46px);
    font-weight: 800;
    line-height: 1.12;
    margin: 0 0 12px;
}

.career-hero h1 span {
    color: #ffd36b;
}

.career-hero p {
    color: rgba(255,255,255,.78);
    max-width: 600px;
    font-size: 14px;
    line-height: 1.65;
    margin: 0;
}

.cp-hero-bottom {
    display: flex;
    flex-wrap: wrap;
    gap: 20px;
    margin-top: 16px;
}

.cp-hero-bottom span {
    color: #fff;
    font-size: 12px;
}

.cp-hero-bottom i {
    color: #ffd36b;
    margin-right: 7px;
}

/* FORM AREA */

.career-application {
    padding: 80px 0 95px;
    background:
        radial-gradient(circle at 5% 15%,rgba(75,64,153,.055),transparent 28%),
        radial-gradient(circle at 95% 80%,rgba(242,169,0,.06),transparent 25%),
        #f7f8fc;
}

.cp-intro {
    text-align: center;
    max-width: 680px;
    margin: 0 auto 45px;
}

.cp-intro span {
    color: #d99500;
    font-size: 12px;
    font-weight: 800;
    letter-spacing: 2px;
    text-transform: uppercase;
}

.cp-intro h2 {
    color: #263b80;
    font-size: clamp(28px,3.5vw,40px);
    font-weight: 850;
    margin: 12px 0;
}

.cp-intro p {
    color: #8490a5;
    font-size: 14px;
    line-height: 1.8;
}

/* MAIN CARD */

.cp-card {
    max-width: 1000px;
    margin: auto;
    background: #fff;
    border: 1px solid #e9ecf4;
    border-radius: 20px;
    box-shadow: 0 25px 70px rgba(31,49,103,.09);
    overflow: hidden;
    animation: cpFadeUp 1s ease both;
}

.cp-card-header {
    padding: 27px 38px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 20px;
    background: #fff;
    border-bottom: 1px solid #edf0f6;
}

.cp-brand {
    display: flex;
    align-items: center;
    gap: 12px;
}

.cp-brand-icon {
    width: 45px;
    height: 45px;
    background: #263b80;
    color: #fff;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 12px;
    font-size: 19px;
}

.cp-brand strong {
    display: block;
    color: #263b80;
    font-size: 14px;
    font-weight: 850;
}

.cp-brand small {
    display: block;
    color: #9aa3b4;
    font-size: 11px;
    margin-top: 4px;
}

.cp-secure {
    font-size: 11px;
    color: #7d8ba2;
}

.cp-secure i {
    color: #27a879;
    margin-right: 5px;
}

/* PROGRESS */

.cp-progress-area {
    padding: 30px 38px 26px;
    background: #fff;
}

.cp-progress-top {
    display: flex;
    justify-content: space-between;
    gap: 15px;
    align-items: center;
    margin-bottom: 22px;
}

.cp-progress-top strong {
    color: #263b80;
    font-size: 13px;
}

.cp-progress-top span {
    color: #929caf;
    font-size: 12px;
}

.cp-progress-track {
    height: 6px;
    border-radius: 20px;
    background: #edf0f7;
    overflow: hidden;
}

.cp-progress-fill {
    height: 100%;
    width: 25%;
    border-radius: inherit;
    background: linear-gradient(90deg,#263b80,#7462c7,#f2a900);
    transition: width .55s cubic-bezier(.2,.8,.2,1);
}

/* STEPS */

.cp-step-indicators {
    display: grid;
    grid-template-columns: repeat(4,1fr);
    gap: 12px;
    margin-top: 27px;
}

.cp-indicator {
    display: flex;
    align-items: center;
    gap: 9px;
    min-width: 0;
}

.cp-indicator-number {
    flex-shrink: 0;
    width: 34px;
    height: 34px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: #f0f2f8;
    color: #9ba4b5;
    border-radius: 50%;
    font-size: 12px;
    font-weight: 800;
    transition: .3s;
}

.cp-indicator.active .cp-indicator-number,
.cp-indicator.completed .cp-indicator-number {
    background: #263b80;
    color: #fff;
    box-shadow: 0 4px 12px rgba(38,59,128,.2);
}

.cp-indicator.completed .cp-indicator-number {
    background: #25a779;
}

.cp-indicator-label {
    color: #929caf;
    font-size: 11px;
    font-weight: 700;
    white-space: nowrap;
}

.cp-indicator.active .cp-indicator-label,
.cp-indicator.completed .cp-indicator-label {
    color: #263b80;
}

/* FORM BODY */

.cp-form-body {
    padding: 38px;
}

.cp-step {
    display: none;
    animation: cpStepIn .45s ease both;
}

.cp-step.active {
    display: block;
}

.cp-section-title {
    display: flex;
    align-items: center;
    gap: 14px;
    margin-bottom: 30px;
}

.cp-section-icon {
    width: 49px;
    height: 49px;
    display: flex;
    justify-content: center;
    align-items: center;
    background: #fff3d5;
    color: #c98c00;
    border-radius: 13px;
    font-size: 19px;
    transition: .3s;
}

.cp-section-title:hover .cp-section-icon {
    transform: rotate(-8deg) scale(1.08);
    background: #263b80;
    color: #fff;
}

.cp-section-title h3 {
    color: #263b80;
    font-size: 19px;
    font-weight: 850;
    margin: 0 0 5px;
}

.cp-section-title p {
    color: #99a2b3;
    font-size: 12px;
    margin: 0;
}

/* FIELDS */

.cp-field {
    margin-bottom: 23px;
}

.cp-field label {
    display: block;
    color: #405071;
    font-size: 12px;
    font-weight: 750;
    margin-bottom: 9px;
}

.cp-field label b {
    color: #e45d5d;
}

.cp-field input,
.cp-field select,
.cp-field textarea {
    width: 100%;
    height: 51px;
    padding: 12px 15px;
    border: 1px solid #e4e8f1;
    border-radius: 8px;
    background: #fafbfe;
    color: #394968;
    font-family: inherit;
    font-size: 13px;
    outline: none;
    transition: .3s;
}

.cp-field textarea {
    height: 110px;
    resize: vertical;
}

.cp-field input:focus,
.cp-field select:focus,
.cp-field textarea:focus {
    background: #fff;
    border-color: #4B4099;
    box-shadow: 0 0 0 4px rgba(75,64,153,.09);
}

.cp-field input::placeholder,
.cp-field textarea::placeholder {
    color: #adb5c3;
}

.cp-field input.invalid,
.cp-field select.invalid {
    border-color: #e15c5c;
    background: #fffafa;
}

.cp-hint {
    display: block;
    color: #a0a8b6;
    font-size: 10px;
    margin-top: 7px;
}

/* INFO NOTE */

.cp-note {
    padding: 16px 18px;
    background: #f2f5ff;
    border-left: 3px solid #4B4099;
    border-radius: 7px;
    color: #64718c;
    font-size: 12px;
    line-height: 1.7;
    margin-bottom: 25px;
}

.cp-note i {
    color: #4B4099;
    margin-right: 7px;
}

/* UPLOAD */

.cp-upload {
    position: relative;
    border: 2px dashed #cdd5e9;
    border-radius: 13px;
    padding: 45px 20px;
    text-align: center;
    background: #f9faff;
    cursor: pointer;
    transition: .3s;
}

.cp-upload:hover,
.cp-upload.dragover {
    border-color: #4B4099;
    background: #f1f2ff;
    transform: translateY(-3px);
}

.cp-upload-icon {
    width: 72px;
    height: 72px;
    display: flex;
    justify-content: center;
    align-items: center;
    background: #fff0cb;
    color: #d99500;
    border-radius: 50%;
    font-size: 26px;
    margin: 0 auto 17px;
    animation: cpFloat 3s ease-in-out infinite;
}

.cp-upload h4 {
    color: #263b80;
    font-size: 16px;
    font-weight: 800;
    margin-bottom: 8px;
}

.cp-upload p {
    color: #919caf;
    font-size: 12px;
    margin: 0;
}

.cp-upload input {
    display: none;
}

.cp-file-preview {
    display: none;
    align-items: center;
    gap: 12px;
    padding: 15px;
    margin-top: 18px;
    border: 1px solid #dce8e2;
    border-radius: 9px;
    background: #f5fbf7;
    text-align: left;
}

.cp-file-preview.show {
    display: flex;
    animation: cpFadeUp .3s ease;
}

.cp-file-preview i {
    color: #25a779;
    font-size: 23px;
}

.cp-file-details {
    flex: 1;
    min-width: 0;
}

.cp-file-details strong {
    display: block;
    color: #354968;
    font-size: 12px;
    overflow-wrap: anywhere;
}

.cp-file-details small {
    color: #8b99a8;
    font-size: 10px;
}

.cp-remove-file {
    border: 0;
    background: none;
    color: #d35b5b;
    cursor: pointer;
    font-size: 17px;
}

/* REVIEW */

.cp-review-card {
    border: 1px solid #e9edf5;
    border-radius: 12px;
    overflow: hidden;
}

.cp-review-heading {
    background: #f3f5fc;
    color: #263b80;
    padding: 14px 18px;
    font-size: 13px;
    font-weight: 800;
}

.cp-review-content {
    padding: 18px;
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 18px;
}

.cp-review-item small {
    display: block;
    color: #9aa3b3;
    font-size: 10px;
    margin-bottom: 5px;
}

.cp-review-item strong {
    color: #405071;
    font-size: 12px;
    overflow-wrap: anywhere;
}

.cp-terms {
    display: flex;
    align-items: flex-start;
    gap: 10px;
    margin-top: 25px;
    color: #78859a;
    font-size: 12px;
    line-height: 1.7;
}

.cp-terms input {
    margin-top: 4px;
    accent-color: #263b80;
}

/* NAVIGATION BUTTONS */

.cp-navigation {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 15px;
    border-top: 1px solid #edf0f6;
    padding-top: 28px;
    margin-top: 30px;
}

.cp-btn {
    border: 0;
    display: inline-flex;
    justify-content: center;
    align-items: center;
    gap: 10px;
    min-width: 150px;
    padding: 14px 22px;
    border-radius: 7px;
    font-size: 12px;
    font-weight: 800;
    cursor: pointer;
    transition: .3s;
}

.cp-btn-prev {
    background: #f0f2f8;
    color: #64718a;
}

.cp-btn-prev:hover {
    background: #e5e9f3;
    transform: translateX(-3px);
}

.cp-btn-next,
.cp-btn-submit {
    background: linear-gradient(110deg,#263b80,#51459c);
    color: #fff;
    box-shadow: 0 7px 20px rgba(38,59,128,.17);
}

.cp-btn-next:hover,
.cp-btn-submit:hover {
    background: linear-gradient(110deg,#f2a900,#e8a000);
    color: #17264e;
    transform: translateY(-3px);
}

.cp-btn-submit {
    background: linear-gradient(110deg,#e2a000,#f2a900);
    color: #17264e;
}

/* BOTTOM INFO */

.cp-bottom-info {
    max-width: 1000px;
    margin: 28px auto 0;
    padding: 24px;
    background: #fff;
    border: 1px solid #e9ecf4;
    border-radius: 12px;
    display: flex;
    align-items: center;
    gap: 17px;
}

.cp-bottom-info > i {
    font-size: 25px;
    color: #d99500;
}

.cp-bottom-info h4 {
    color: #263b80;
    font-size: 14px;
    font-weight: 800;
    margin: 0 0 5px;
}

.cp-bottom-info p {
    color: #8994a8;
    font-size: 11px;
    margin: 0;
}

/* ANIMATIONS */

@keyframes cpFloat {
    0%,100% { transform: translateY(0); }
    50% { transform: translateY(-13px); }
}

@keyframes cpRotate {
    to { transform: rotate(360deg); }
}

@keyframes cpFadeUp {
    from { opacity: 0; transform: translateY(25px); }
    to { opacity: 1; transform: translateY(0); }
}

@keyframes cpStepIn {
    from { opacity: 0; transform: translateX(20px); }
    to { opacity: 1; transform: translateX(0); }
}

@media(max-width:767px) {
    .career-hero {
        min-height: 155px;
        padding: 28px 0 32px;
    }
    .career-hero-content {
        max-width: 100%;
    }
    .cp-resume-visual {
        display: none;
    }

    .career-application {
        padding: 55px 0;
    }

    .cp-card-header {
        padding: 20px;
    }

    .cp-progress-area {
        padding: 24px 20px;
    }

    .cp-form-body {
        padding: 25px 20px;
    }

    .cp-step-indicators {
        gap: 5px;
    }

    .cp-indicator {
        flex-direction: column;
        text-align: center;
        gap: 6px;
    }

    .cp-indicator-label {
        font-size: 9px;
        white-space: normal;
    }

    .cp-secure {
        display: none;
    }

    .cp-review-content {
        grid-template-columns: 1fr;
    }

    .cp-navigation {
        gap: 10px;
    }

    .cp-btn {
        min-width: 0;
        padding: 13px 15px;
        flex: 1;
    }

    .cp-bottom-info {
        margin: 20px 15px 0;
    }
}


/* SUCCESS POPUP - shown only after Laravel confirms successful submission */
.cp-success-overlay {
    position: fixed;
    inset: 0;
    z-index: 99999;
    display: flex;
    align-items: flex-start;
    justify-content: center;
    padding: 85px 20px 20px;
    background: rgba(15, 25, 58, .48);
    backdrop-filter: blur(4px);
    animation: cpModalFade .3s ease both;
}
.cp-success-modal {
    position: relative;
    width: 100%;
    max-width: 470px;
    padding: 38px 32px 32px;
    border-radius: 18px;
    background: #fff;
    text-align: center;
    box-shadow: 0 25px 80px rgba(5, 15, 45, .3);
    animation: cpModalPop .45s cubic-bezier(.2,.8,.2,1) both;
}
.cp-success-close {
    position: absolute;
    top: 12px;
    right: 15px;
    width: 32px;
    height: 32px;
    border: 0;
    border-radius: 50%;
    background: #f1f3f8;
    color: #64718a;
    font-size: 18px;
    cursor: pointer;
}
.cp-success-icon {
    width: 76px;
    height: 76px;
    display: grid;
    place-items: center;
    margin: 0 auto 19px;
    border-radius: 50%;
    background: #e8f8ef;
    color: #20a46b;
    font-size: 34px;
    animation: cpSuccessPulse 1.8s ease-in-out infinite;
}
.cp-success-modal h3 {
    margin: 0 0 10px;
    color: #263b80;
    font-size: 24px;
    font-weight: 850;
}
.cp-success-modal p {
    margin: 0 auto 24px;
    max-width: 360px;
    color: #78859a;
    font-size: 14px;
    line-height: 1.7;
}
.cp-success-ok {
    min-width: 130px;
    padding: 12px 25px;
    border: 0;
    border-radius: 7px;
    background: linear-gradient(110deg,#263b80,#51459c);
    color: #fff;
    font-size: 13px;
    font-weight: 800;
    cursor: pointer;
    transition: .25s;
}
.cp-success-ok:hover {
    background: linear-gradient(110deg,#f2a900,#e8a000);
    color: #17264e;
    transform: translateY(-2px);
}
@keyframes cpModalFade {
    from { opacity: 0; }
    to { opacity: 1; }
}
@keyframes cpModalPop {
    from { opacity: 0; transform: translateY(18px) scale(.94); }
    to { opacity: 1; transform: translateY(0) scale(1); }
}
@keyframes cpSuccessPulse {
    0%,100% { box-shadow: 0 0 0 0 rgba(32,164,107,.12); }
    50% { box-shadow: 0 0 0 10px rgba(32,164,107,0); }
}
@media(max-width:480px) {
    .cp-success-overlay { padding-top: 72px; }
    .cp-success-modal { padding: 34px 22px 26px; }
    .cp-success-modal h3 { font-size: 21px; }
}

@media(prefers-reduced-motion:reduce) {
    .careers-page *,
    .careers-page *:before,
    .careers-page *:after {
        animation-duration: .01ms !important;
        animation-iteration-count: 1 !important;
        transition-duration: .01ms !important;
        scroll-behavior: auto !important;
    }
}
</style>


<div class="careers-page">

    @if(session('success'))
        <div class="cp-success-overlay" id="cpSuccessOverlay"
             role="dialog" aria-modal="true" aria-labelledby="cpSuccessTitle">
            <div class="cp-success-modal">
                <button type="button" class="cp-success-close" id="cpSuccessClose"
                        aria-label="Close">&times;</button>
                <div class="cp-success-icon">
                    <i class="fas fa-check"></i>
                </div>
                <h3 id="cpSuccessTitle">Application Submitted!</h3>
                <p>Your resume and application details have been submitted successfully. Thank you for your interest in Softmech India Pvt. Ltd. Our HR team will review your profile.</p>
                <button type="button" class="cp-success-ok" id="cpSuccessOk">Thank You</button>
            </div>
        </div>
    @endif

    <!-- HERO -->

    <section class="career-hero">

        <div class="cp-orb one"></div>
        <div class="cp-orb two"></div>
        <div class="cp-orb three"></div>

        <div class="cp-resume-visual" aria-hidden="true">
            <div class="cp-resume-top">
                <div class="cp-resume-avatar"><i class="fas fa-user"></i></div>
                <div>
                    <div class="cp-resume-name">MY RESUME<span class="cp-resume-cursor"></span></div>
                    <div class="cp-resume-role">Professional Profile</div>
                </div>
                <div class="cp-resume-tag">CV / 2026</div>
            </div>
            <div class="cp-resume-body">
                <div>
                    <div class="cp-resume-label">PROFILE</div>
                    <div class="cp-type-line"></div>
                    <div class="cp-type-line mid"></div>
                    <div class="cp-type-line short"></div>
                    <div class="cp-resume-label" style="margin-top:9px;">EXPERIENCE</div>
                    <div class="cp-type-line mid"></div>
                </div>
                <div>
                    <div class="cp-resume-label">SKILLS</div>
                    <div class="cp-type-line gold"></div>
                    <div class="cp-type-line mid"></div>
                    <div class="cp-type-line short"></div>
                    <div class="cp-resume-label" style="margin-top:9px;">EDUCATION</div>
                    <div class="cp-type-line"></div>
                </div>
            </div>
            <div class="cp-resume-progress"></div>
        </div>

        <div class="container">

            <div class="career-hero-content">

                <div class="cp-eyebrow">
                    Careers at Softmech
                </div>

                <h1>
                    Submit Your<br>
                    <span>Resume</span>
                </h1>

                <p>
                    Share your professional details and latest resume.
                    Our recruitment team will review your profile for
                    suitable opportunities at Softmech Solutions.
                </p>

                <div class="cp-hero-bottom">
                    <span><i class="fas fa-check-circle"></i> Secure Application</span>
                    <span><i class="fas fa-check-circle"></i> HR Team Review</span>
                    <span><i class="fas fa-check-circle"></i> Career Opportunities</span>
                </div>

            </div>

        </div>

    </section>


    <!-- APPLICATION -->

    <section class="career-application">

        <div class="container">

            <div class="cp-intro">
                <span>Start Your Journey</span>
                <h2>Let's Get to Know You</h2>
                <p>
                    Complete your application in four simple steps.
                    Share your details and upload your latest resume
                    for our recruitment team.
                </p>
            </div>


            <div class="cp-card">

                <!-- HEADER -->

                <div class="cp-card-header">

                    <div class="cp-brand">
                        <div class="cp-brand-icon">
                            <i class="fas fa-user-tie"></i>
                        </div>

                        <div>
                            <strong>SOFTMECH CAREERS</strong>
                            <small>Candidate Application Portal</small>
                        </div>
                    </div>

                    <div class="cp-secure">
                        <i class="fas fa-shield-alt"></i>
                        Application Details
                    </div>

                </div>


                <!-- PROGRESS -->

                <div class="cp-progress-area">

                    <div class="cp-progress-top">
                        <strong id="cpStepTitle">Personal Information</strong>
                        <span id="cpStepCount">Step 1 of 4</span>
                    </div>

                    <div class="cp-progress-track">
                        <div class="cp-progress-fill" id="cpProgress"></div>
                    </div>

                    <div class="cp-step-indicators">

                        <div class="cp-indicator active">
                            <div class="cp-indicator-number">1</div>
                            <div class="cp-indicator-label">Personal</div>
                        </div>

                        <div class="cp-indicator">
                            <div class="cp-indicator-number">2</div>
                            <div class="cp-indicator-label">Professional</div>
                        </div>

                        <div class="cp-indicator">
                            <div class="cp-indicator-number">3</div>
                            <div class="cp-indicator-label">Education</div>
                        </div>

                        <div class="cp-indicator">
                            <div class="cp-indicator-number">4</div>
                            <div class="cp-indicator-label">Resume & Review</div>
                        </div>

                    </div>

                </div>


                <!-- FORM -->

                <div class="cp-form-body">

                    @if(session('error'))
                        <div class="alert alert-danger mb-4" role="alert">
                            {{ session('error') }}
                        </div>
                    @endif

                    @if($errors->any())
                        <div class="alert alert-danger mb-4" role="alert">
                            <strong>Please correct the following errors:</strong>
                            <ul class="mb-0 mt-2">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form id="careerApplicationForm"
                          action="{{ route('careers.apply') }}"
                          method="POST"
                          enctype="multipart/form-data"
                          novalidate>
                        @csrf

                        <!-- STEP 1 -->

                        <div class="cp-step active" data-step="0">

                            <div class="cp-section-title">

                                <div class="cp-section-icon">
                                    <i class="fas fa-user"></i>
                                </div>

                                <div>
                                    <h3>Personal Information</h3>
                                    <p>Let's start with your basic details.</p>
                                </div>

                            </div>

                            <div class="row">

                                <div class="col-md-6">
                                    <div class="cp-field">
                                        <label>Full Name <b>*</b></label>
                                        <input type="text" name="full_name"
                                               placeholder="Enter your full name"
                                               autocomplete="name" required>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="cp-field">
                                        <label>Email Address <b>*</b></label>
                                        <input type="email" name="email"
                                               placeholder="example@email.com"
                                               autocomplete="email" required>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="cp-field">
                                        <label>Mobile Number <b>*</b></label>
                                        <input type="tel" name="mobile"
                                               placeholder="10 digit mobile number"
                                               pattern="[0-9]{10}"
                                               maxlength="10"
                                               inputmode="numeric" required>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="cp-field">
                                        <label>Date of Birth</label>
                                        <input type="date" name="dob">
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="cp-field">
                                        <label>Gender</label>
                                        <select name="gender">
                                            <option value="">Select Gender</option>
                                            <option>Male</option>
                                            <option>Female</option>
                                            <option>Other</option>
                                            <option>Prefer not to say</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="cp-field">
                                        <label>City</label>
                                        <input type="text" name="city"
                                               placeholder="Your current city">
                                    </div>
                                </div>

                                <div class="col-12">
                                    <div class="cp-field">
                                        <label>Current Address</label>
                                        <textarea name="address"
                                                  placeholder="Enter your current address"></textarea>
                                    </div>
                                </div>

                            </div>

                        </div>


                        <!-- STEP 2 -->

                        <div class="cp-step" data-step="1">

                            <div class="cp-section-title">

                                <div class="cp-section-icon">
                                    <i class="fas fa-briefcase"></i>
                                </div>

                                <div>
                                    <h3>Professional Information</h3>
                                    <p>Tell us about your experience and career goals.</p>
                                </div>

                            </div>

                            <div class="row">

                                <div class="col-md-6">
                                    <div class="cp-field">
                                        <label>Position Applying For <b>*</b></label>
                                        <select name="position" required>
    <option value="">Select Position</option>
    <option>Railway Project Executive</option>
    <option>PHP Developer</option>
    <option>Laravel Developer</option>
    <option>Senior PHP Developer</option>
    <option>Frontend Developer</option>
    <option>Web Designer</option>
    <option>UI/UX Designer</option>
    <option>IT Support / Coordinator</option>
    <option>Application Support</option>
    <option>Sr. Application Support</option>
    <option>Application Support & Training Executive</option>
    <option>Technical Support Executive</option>
    
    <option>Software Tester / QA</option>
    <option>Business Development Executive</option>
    <option>Digital Marketing Executive</option>
    <option>HR Executive</option>
    <option>Project Coordinator</option>
    <option>Internship</option>
    <option>Other</option>
</select>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="cp-field">
                                        <label>Total Experience <b>*</b></label>
                                        <select name="experience" required>
                                            <option value="">Select Experience</option>
                                            <option>Fresher</option>
                                            <option>0–1 Year</option>
                                            <option>1–3 Years</option>
                                            <option>3–5 Years</option>
                                            <option>5–8 Years</option>
                                            <option>8+ Years</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="cp-field">
                                        <label>Current Company</label>
                                        <input type="text" name="company"
                                               placeholder="Company name">
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="cp-field">
                                        <label>Current Designation</label>
                                        <input type="text" name="designation"
                                               placeholder="Current job title">
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="cp-field">
                                        <label>Current CTC (LPA)</label>
                                        <input type="number" name="current_ctc"
                                               min="0" step="0.1"
                                               placeholder="e.g. 4.5">
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="cp-field">
                                        <label>Expected CTC (LPA) <b>*</b></label>
                                        <input type="number" name="expected_ctc"
                                               min="0" step="0.1"
                                               placeholder="e.g. 6.5" required>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="cp-field">
                                        <label>Notice Period</label>
                                        <select name="notice_period">
                                            <option value="">Select Notice Period</option>
                                            <option>Immediate</option>
                                            <option>15 Days</option>
                                            <option>30 Days</option>
                                            <option>45 Days</option>
                                            <option>60 Days</option>
                                            <option>90 Days</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="cp-field">
                                        <label>LinkedIn Profile</label>
                                        <input type="url" name="linkedin"
                                               placeholder="https://linkedin.com/in/...">
                                    </div>
                                </div>

                                <div class="col-12">
                                    <div class="cp-note">
                                        <i class="fas fa-info-circle"></i>
                                        Freshers can select Fresher in experience
                                        and leave current company and CTC fields blank.
                                    </div>
                                </div>

                            </div>

                        </div>


                        <!-- STEP 3 -->

                        <div class="cp-step" data-step="2">

                            <div class="cp-section-title">

                                <div class="cp-section-icon">
                                    <i class="fas fa-graduation-cap"></i>
                                </div>

                                <div>
                                    <h3>Education Details</h3>
                                    <p>Share your academic qualifications.</p>
                                </div>

                            </div>

                            <div class="row">

                                <div class="col-md-6">
                                    <div class="cp-field">
                                        <label>Highest Qualification <b>*</b></label>
                                        <select name="qualification" required>
                                            <option value="">Select Qualification</option>
                                            <option>10th</option>
                                            <option>12th</option>
                                            <option>Diploma</option>
                                            <option>Graduation</option>
                                            <option>Post Graduation</option>
                                            <option>B.Tech / B.E.</option>
                                            <option>M.Tech / M.E.</option>
                                            <option>MCA</option>
                                            <option>MBA</option>
                                            <option>Other</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="cp-field">
                                        <label>University / Institute</label>
                                        <input type="text" name="university"
                                               placeholder="Institute name">
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="cp-field">
                                        <label>Passing Year</label>
                                        <select name="passing_year">
                                            <option value="">Select Passing Year</option>
                                            @for($year = date('Y'); $year >= date('Y') - 35; $year--)
                                                <option value="{{ $year }}">{{ $year }}</option>
                                            @endfor
                                        </select>
                                    </div>
                                </div>

                                <div class="col-12">
                                    <div class="cp-note">
                                        <i class="fas fa-lightbulb"></i>
                                        Please provide accurate education details
                                        to help our HR team evaluate your profile.
                                    </div>
                                </div>

                            </div>

                        </div>


                        <!-- STEP 4 -->

                        <div class="cp-step" data-step="3">

                            <div class="cp-section-title">

                                <div class="cp-section-icon">
                                    <i class="fas fa-file-upload"></i>
                                </div>

                                <div>
                                    <h3>Resume & Final Review</h3>
                                    <p>Upload your resume and review your details.</p>
                                </div>

                            </div>

                            <div class="cp-field">

                                <label>Upload Resume <b>*</b></label>

                                <label for="cpResume" class="cp-upload" id="cpUploadArea">

                                    <div class="cp-upload-icon">
                                        <i class="fas fa-cloud-upload-alt"></i>
                                    </div>

                                    <h4>Drop your resume here</h4>

                                    <p>
                                        or click to browse your files<br>
                                        PDF, DOC, DOCX · Maximum 5 MB
                                    </p>

                                    <input type="file" id="cpResume"
                                           name="resume"
                                           accept=".pdf,.doc,.docx"
                                           required>

                                </label>

                                <div class="cp-file-preview" id="cpFilePreview">

                                    <i class="fas fa-file-alt"></i>

                                    <div class="cp-file-details">
                                        <strong id="cpFileName"></strong>
                                        <small id="cpFileSize"></small>
                                    </div>

                                    <button type="button" class="cp-remove-file"
                                            id="cpRemoveFile"
                                            aria-label="Remove resume">
                                        <i class="fas fa-trash-alt"></i>
                                    </button>

                                </div>

                            </div>

                            <div class="cp-field" style="margin-top:25px;">
                                <label>Cover Letter / Additional Message</label>
                                <textarea name="message"
                                          placeholder="Tell us about your skills, achievements and why you would like to join Softmech..."></textarea>
                            </div>

                            <div class="cp-review-card">

                                <div class="cp-review-heading">
                                    <i class="fas fa-clipboard-check"></i>
                                    Application Summary
                                </div>

                                <div class="cp-review-content" id="cpReview">
                                    <div class="cp-review-item">
                                        <small>Candidate Name</small>
                                        <strong>Not provided</strong>
                                    </div>
                                    <div class="cp-review-item">
                                        <small>Position</small>
                                        <strong>Not selected</strong>
                                    </div>
                                </div>

                            </div>

                            <label class="cp-terms">
                                <input type="checkbox"
                                       name="consent"
                                       id="cpConsent"
                                       value="1"
                                       required>
                                <span>
                                    I confirm that the information provided is
                                    accurate and agree that Softmech Solutions
                                    may contact me regarding recruitment opportunities.
                                </span>
                            </label>

                        </div>


                        <!-- NAVIGATION -->

                        <div class="cp-navigation">

                            <button type="button" class="cp-btn cp-btn-prev"
                                    id="cpPrevious" style="visibility:hidden;">
                                <i class="fas fa-arrow-left"></i>
                                Previous
                            </button>

                            <button type="button" class="cp-btn cp-btn-next"
                                    id="cpNext">
                                Continue
                                <i class="fas fa-arrow-right"></i>
                            </button>

                            <button type="submit" class="cp-btn cp-btn-submit"
                                    id="cpSubmit" style="display:none;">
                                Submit Application
                                <i class="fas fa-paper-plane"></i>
                            </button>

                        </div>

                    </form>

                </div>

            </div>


            <!-- BOTTOM INFO -->

            <div class="cp-bottom-info">

                <i class="fas fa-headset"></i>

                <div>
                    <h4>We're Happy to Hear From You</h4>
                    <p>
                        Our recruitment team will review your profile
                        for relevant opportunities at Softmech Solutions.
                    </p>
                </div>

            </div>

        </div>

    </section>

</div>


<script>
document.addEventListener('DOMContentLoaded', function() {

    const form = document.getElementById('careerApplicationForm');
    const steps = Array.from(document.querySelectorAll('.cp-step'));
    const indicators = document.querySelectorAll('.cp-indicator');

    const progress = document.getElementById('cpProgress');
    const stepTitle = document.getElementById('cpStepTitle');
    const stepCount = document.getElementById('cpStepCount');

    const previousBtn = document.getElementById('cpPrevious');
    const nextBtn = document.getElementById('cpNext');
    const submitBtn = document.getElementById('cpSubmit');

    const titles = [
        'Personal Information',
        'Professional Information',
        'Education Details',
        'Resume & Final Review'
    ];

    let currentStep = 0;

    function showStep(index) {

        currentStep = index;

        steps.forEach(function(step, i) {
            step.classList.toggle('active', i === index);
        });

        indicators.forEach(function(indicator, i) {

            indicator.classList.toggle('active', i === index);
            indicator.classList.toggle('completed', i < index);

            const number = indicator.querySelector('.cp-indicator-number');

            number.innerHTML = i < index
                ? '<i class="fas fa-check"></i>'
                : i + 1;
        });

        progress.style.width = ((index + 1) * 25) + '%';

        stepTitle.textContent = titles[index];
        stepCount.textContent = 'Step ' + (index + 1) + ' of 4';

        previousBtn.style.visibility = index === 0 ? 'hidden' : 'visible';

        nextBtn.style.display = index === 3 ? 'none' : 'inline-flex';
        submitBtn.style.display = index === 3 ? 'inline-flex' : 'none';

        if (index === 3) {
            updateReview();
        }

        document.querySelector('.cp-card').scrollIntoView({
            behavior: 'smooth',
            block: 'start'
        });
    }

    // VALIDATE CURRENT STEP

    function validateStep() {

        const currentFields = steps[currentStep].querySelectorAll(
            'input:not([type="checkbox"]):not([type="file"]), select, textarea'
        );

        let valid = true;
        let firstInvalid = null;

        currentFields.forEach(function(field) {

            field.classList.remove('invalid');

            if (!field.checkValidity()) {

                field.classList.add('invalid');
                valid = false;

                if (!firstInvalid) {
                    firstInvalid = field;
                }
            }

        });

        if (firstInvalid) {

            firstInvalid.focus();

            firstInvalid.reportValidity();

        }

        return valid;
    }

    // NEXT

    nextBtn.addEventListener('click', function() {

        if (!validateStep()) return;

        if (currentStep < steps.length - 1) {
            showStep(currentStep + 1);
        }

    });

    // PREVIOUS

    previousBtn.addEventListener('click', function() {

        if (currentStep > 0) {
            showStep(currentStep - 1);
        }

    });

    // CLEAR ERROR ON INPUT

    form.querySelectorAll('input,select,textarea').forEach(function(field) {

        field.addEventListener('input', function() {
            this.classList.remove('invalid');
        });

        field.addEventListener('change', function() {
            this.classList.remove('invalid');
        });

    });

    // FILE UPLOAD

    const fileInput = document.getElementById('cpResume');
    const uploadArea = document.getElementById('cpUploadArea');
    const filePreview = document.getElementById('cpFilePreview');
    const fileName = document.getElementById('cpFileName');
    const fileSize = document.getElementById('cpFileSize');
    const removeFile = document.getElementById('cpRemoveFile');

    function validateFile(file) {

        if (!file) return false;

        const extension = file.name.split('.').pop().toLowerCase();

        const allowed = ['pdf', 'doc', 'docx'];

        if (!allowed.includes(extension)) {
            alert('Please upload PDF, DOC or DOCX format only.');
            return false;
        }

        if (file.size > 5 * 1024 * 1024) {
            alert('Resume must not exceed 5 MB.');
            return false;
        }

        if (file.size === 0) {
            alert('The selected file is empty.');
            return false;
        }

        return true;
    }

    function displayFile(file) {

        if (!validateFile(file)) {
            fileInput.value = '';
            filePreview.classList.remove('show');
            return;
        }

        fileName.textContent = file.name;

        fileSize.textContent =
            (file.size / (1024 * 1024)).toFixed(2) + ' MB';

        filePreview.classList.add('show');
    }

    fileInput.addEventListener('change', function() {

        const file = this.files[0];

        if (file) {
            displayFile(file);
        }

    });

    removeFile.addEventListener('click', function() {

        fileInput.value = '';
        filePreview.classList.remove('show');

    });

    // DRAG AND DROP

    ['dragenter', 'dragover'].forEach(function(event) {

        uploadArea.addEventListener(event, function(e) {
            e.preventDefault();
            uploadArea.classList.add('dragover');
        });

    });

    ['dragleave', 'drop'].forEach(function(event) {

        uploadArea.addEventListener(event, function(e) {
            e.preventDefault();
            uploadArea.classList.remove('dragover');
        });

    });

    uploadArea.addEventListener('drop', function(e) {

        const file = e.dataTransfer.files[0];

        if (!file || !validateFile(file)) return;

        const transfer = new DataTransfer();
        transfer.items.add(file);

        fileInput.files = transfer.files;

        displayFile(file);

    });

    // REVIEW SUMMARY

    function getValue(name) {

        const field = form.elements[name];

        if (!field) return 'Not provided';

        return field.value.trim() || 'Not provided';
    }

    function updateReview() {

        const review = document.getElementById('cpReview');

        const data = [
            ['Candidate Name', getValue('full_name')],
            ['Email Address', getValue('email')],
            ['Mobile Number', getValue('mobile')],
            ['Position', getValue('position')],
            ['Experience', getValue('experience')],
            ['Current Company', getValue('company')],
            ['Expected CTC', getValue('expected_ctc') === 'Not provided'
                ? 'Not provided'
                : getValue('expected_ctc') + ' LPA'],
            ['Qualification', getValue('qualification')],
            ['Passing Year', getValue('passing_year')],
            ['Resume', fileInput.files[0] ? fileInput.files[0].name : 'Not uploaded']
        ];

        review.innerHTML = '';

        data.forEach(function(item) {

            const box = document.createElement('div');
            box.className = 'cp-review-item';

            const label = document.createElement('small');
            label.textContent = item[0];

            const value = document.createElement('strong');
            value.textContent = item[1];

            box.appendChild(label);
            box.appendChild(value);

            review.appendChild(box);

        });

    }

    // FINAL FORM SUBMISSION

    form.addEventListener('submit', function(e) {

        // Validate the visible final step.
        if (!validateStep()) {
            e.preventDefault();
            return;
        }

        // Resume is required.
        if (!fileInput.files.length) {
            e.preventDefault();
            alert('Please upload your resume.');
            uploadArea.scrollIntoView({
                behavior: 'smooth',
                block: 'center'
            });
            return;
        }

        if (!validateFile(fileInput.files[0])) {
            e.preventDefault();
            return;
        }

        // Candidate consent is required.
        const consent = document.getElementById('cpConsent');
        if (!consent.checked) {
            e.preventDefault();
            alert('Please accept the declaration before submitting.');
            consent.focus();
            return;
        }

        // Allow the browser to submit the multipart form to Laravel.
        submitBtn.disabled = true;
        submitBtn.innerHTML =
            'Submitting... <i class="fas fa-spinner fa-spin"></i>';
    });

    // SUCCESS POPUP: Laravel flash message means the application was saved.
    const successOverlay = document.getElementById('cpSuccessOverlay');
    const successClose = document.getElementById('cpSuccessClose');
    const successOk = document.getElementById('cpSuccessOk');

    function closeSuccessPopup() {
        if (successOverlay) {
            successOverlay.style.animation = 'cpModalFade .2s ease reverse both';
            setTimeout(function () {
                successOverlay.remove();
            }, 200);
        }
    }

    if (successClose) {
        successClose.addEventListener('click', closeSuccessPopup);
    }

    if (successOk) {
        successOk.addEventListener('click', closeSuccessPopup);
    }

    if (successOverlay) {
        successOverlay.addEventListener('click', function (event) {
            if (event.target === successOverlay) {
                closeSuccessPopup();
            }
        });

        document.addEventListener('keydown', function (event) {
            if (event.key === 'Escape') {
                closeSuccessPopup();
            }
        });
    }

    showStep(0);

});
</script>

@endsection
