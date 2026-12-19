{{-- =========================================================
    AttenZ AI Chat Widget
    File:
    resources/views/partials/ai-chat-widget.blade.php
========================================================= --}}


    <style>
        /* =========================================================
           AI CHAT WIDGET
        ========================================================= */

        #attenz-ai-widget {
            --ai-primary: #2563eb;
            --ai-primary-dark: #1d4ed8;
            --ai-bg: #ffffff;
            --ai-text: #111827;
            --ai-muted: #6b7280;
            --ai-border: #e5e7eb;
            --ai-user-bg: #2563eb;
            --ai-ai-bg: #f3f4f6;

            position: fixed;
            right: 24px;
            bottom: 24px;
            z-index: 99999;
            font-family:
                Inter,
                -apple-system,
                BlinkMacSystemFont,
                "Segoe UI",
                Roboto,
                Arial,
                sans-serif;
        }

        /* =========================================================
           FLOATING BUTTON
        ========================================================= */

        .attenz-ai-button {
            width: 58px;
            height: 58px;
            border: 0;
            border-radius: 50%;
            cursor: pointer;

            display: flex;
            align-items: center;
            justify-content: center;

            color: #ffffff;

            background: linear-gradient(135deg,
                    #0f172a 0%,
                    #1e3a8a 55%,
                    #2563eb 100%);

            box-shadow:
                0 12px 30px rgba(30, 58, 138, 0.35),
                0 4px 10px rgba(0, 0, 0, 0.14);

            transition:
                transform 0.25s ease,
                box-shadow 0.25s ease;
        }

        .attenz-ai-button:hover {
            transform: translateY(-3px) scale(1.03);

            box-shadow:
                0 14px 35px rgba(37, 99, 235, 0.38),
                0 5px 12px rgba(0, 0, 0, 0.15);
        }

        .attenz-ai-button:active {
            transform: scale(0.96);
        }

        .attenz-ai-button svg {
            width: 29px;
            height: 29px;
        }

        /* Notification dot */

        .attenz-ai-notification {
            position: absolute;
            top: 1px;
            right: 1px;

            width: 15px;
            height: 15px;

            background: #22c55e;
            border: 3px solid #ffffff;
            border-radius: 50%;
        }

        /* =========================================================
           CHAT WINDOW
        ========================================================= */

        .attenz-ai-window {
            position: absolute;
            right: 0;
            bottom: 78px;

            width: 390px;
            max-width: calc(100vw - 32px);
            height: 570px;
            max-height: calc(100vh - 120px);

            background: var(--ai-bg);
            border: 1px solid rgba(229, 231, 235, 0.9);
            border-radius: 20px;

            overflow: hidden;

            display: flex;
            flex-direction: column;

            box-shadow:
                0 25px 70px rgba(15, 23, 42, 0.20),
                0 8px 25px rgba(15, 23, 42, 0.10);

            opacity: 0;
            visibility: hidden;
            transform: translateY(15px) scale(0.97);
            transform-origin: bottom right;

            transition:
                opacity 0.22s ease,
                visibility 0.22s ease,
                transform 0.22s ease;
        }

        .attenz-ai-window.active {
            opacity: 1;
            visibility: visible;
            transform: translateY(0) scale(1);
        }

        /* =========================================================
           HEADER
        ========================================================= */

        .attenz-ai-header {
            min-height: 76px;

            padding: 14px 16px;

            display: flex;
            align-items: center;
            justify-content: space-between;

            background: linear-gradient(135deg,
                    #0b162c 0%,
                    #1e3a8a 58%,
                    #2563eb 100%);

            color: #ffffff;
        }

        .attenz-ai-role-badge {
            display: inline-flex;
            align-items: center;
            padding: 2px 8px;
            border-radius: 999px;
            background: rgba(255, 255, 255, 0.16);
            border: 1px solid rgba(255, 255, 255, 0.24);
            color: #e0f2fe;
            font-size: 10px;
            font-weight: 600;
            letter-spacing: 0.03em;
            margin-left: 6px;
            vertical-align: middle;
        }

        .attenz-ai-header-left {
            display: flex;
            align-items: center;
            gap: 11px;
            min-width: 0;
        }

        .attenz-ai-avatar {
            width: 44px;
            height: 44px;

            flex: 0 0 44px;

            border-radius: 14px;

            display: flex;
            align-items: center;
            justify-content: center;

            background: rgba(255, 255, 255, 0.18);
            border: 1px solid rgba(255, 255, 255, 0.25);

            backdrop-filter: blur(10px);
        }

        .attenz-ai-avatar svg {
            width: 25px;
            height: 25px;
        }

        .attenz-ai-header-info {
            min-width: 0;
        }

        .attenz-ai-title {
            margin: 0;

            font-size: 16px;
            font-weight: 700;
            line-height: 20px;

            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .attenz-ai-status {
            display: flex;
            align-items: center;
            gap: 6px;

            margin-top: 3px;

            font-size: 12px;
            color: rgba(255, 255, 255, 0.85);
        }

        .attenz-ai-status-dot {
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: #4ade80;
            box-shadow: 0 0 0 3px rgba(74, 222, 128, 0.15);
        }

        .attenz-ai-header-actions {
            display: flex;
            align-items: center;
            gap: 4px;
        }

        .attenz-ai-header-btn {
            width: 34px;
            height: 34px;

            border: 0;
            border-radius: 10px;

            display: flex;
            align-items: center;
            justify-content: center;

            background: rgba(255, 255, 255, 0.12);
            color: #ffffff;

            cursor: pointer;

            transition: background 0.2s ease;
        }

        .attenz-ai-header-btn:hover {
            background: rgba(255, 255, 255, 0.22);
        }

        .attenz-ai-header-btn svg {
            width: 17px;
            height: 17px;
        }

        /* =========================================================
           CHAT BODY
        ========================================================= */

        .attenz-ai-messages {
            flex: 1;

            padding: 18px 15px;

            overflow-y: auto;
            overflow-x: hidden;

            background:
                radial-gradient(circle at top right,
                    rgba(37, 99, 235, 0.035),
                    transparent 35%),
                #ffffff;

            scroll-behavior: smooth;
        }

        .attenz-ai-messages::-webkit-scrollbar {
            width: 5px;
        }

        .attenz-ai-messages::-webkit-scrollbar-track {
            background: transparent;
        }

        .attenz-ai-messages::-webkit-scrollbar-thumb {
            background: #d1d5db;
            border-radius: 10px;
        }

        /* =========================================================
           WELCOME MESSAGE
        ========================================================= */

        .attenz-ai-welcome {
            text-align: center;
            padding: 15px 10px 20px;
        }

        .attenz-ai-welcome-icon {
            width: 58px;
            height: 58px;

            margin: 0 auto 12px;

            border-radius: 18px;

            display: flex;
            align-items: center;
            justify-content: center;

            color: #ffffff;

            background: linear-gradient(135deg,
                    #2563eb,
                    #7c3aed);

            box-shadow:
                0 10px 25px rgba(37, 99, 235, 0.20);
        }

        .attenz-ai-welcome-icon svg {
            width: 30px;
            height: 30px;
        }

        .attenz-ai-welcome h4 {
            margin: 0 0 6px;

            color: #111827;

            font-size: 16px;
            font-weight: 700;
        }

        .attenz-ai-welcome p {
            max-width: 290px;

            margin: 0 auto;

            color: #6b7280;

            font-size: 13px;
            line-height: 19px;
        }

        /* =========================================================
           QUICK QUESTIONS
        ========================================================= */

        .attenz-ai-quick {
            display: flex;
            flex-wrap: wrap;
            gap: 7px;

            padding: 0 4px 17px;
        }

        .attenz-ai-quick-btn {
            padding: 8px 11px;

            border: 1px solid #e5e7eb;
            border-radius: 20px;

            background: #ffffff;
            color: #374151;

            font-size: 12px;
            line-height: 16px;

            cursor: pointer;

            transition:
                background 0.2s ease,
                border-color 0.2s ease,
                color 0.2s ease;
        }

        .attenz-ai-quick-btn:hover {
            background: #eff6ff;
            border-color: #bfdbfe;
            color: #2563eb;
        }

        /* =========================================================
           MESSAGE ROW
        ========================================================= */

        .attenz-ai-message-row {
            display: flex;
            margin-bottom: 13px;
        }

        .attenz-ai-message-row.user {
            justify-content: flex-end;
        }

        .attenz-ai-message-row.ai {
            justify-content: flex-start;
        }

        .attenz-ai-message {
            max-width: 82%;

            padding: 10px 13px;

            border-radius: 15px;

            font-size: 13px;
            line-height: 19px;

            word-break: break-word;
            overflow-wrap: anywhere;
        }

        .attenz-ai-message-row.user .attenz-ai-message {
            color: #ffffff;

            background: linear-gradient(135deg,
                    #2563eb,
                    #4f46e5);

            border-bottom-right-radius: 5px;

            box-shadow:
                0 4px 12px rgba(37, 99, 235, 0.14);
        }

        .attenz-ai-message-row.ai .attenz-ai-message {
            color: #1f2937;

            background: #f3f4f6;

            border-bottom-left-radius: 5px;
        }

        .attenz-ai-message-time {
            margin-top: 4px;

            font-size: 10px;
            line-height: 12px;

            opacity: 0.65;
            text-align: right;
        }

        /* =========================================================
           TYPING INDICATOR
        ========================================================= */

        .attenz-ai-typing {
            display: none;
            justify-content: flex-start;

            margin-bottom: 13px;
        }

        .attenz-ai-typing.active {
            display: flex;
        }

        .attenz-ai-typing-bubble {
            padding: 11px 14px;

            border-radius: 15px;
            border-bottom-left-radius: 5px;

            background: #f3f4f6;
        }

        .attenz-ai-typing-dots {
            display: flex;
            align-items: center;
            gap: 4px;
        }

        .attenz-ai-typing-dots span {
            width: 6px;
            height: 6px;

            border-radius: 50%;

            background: #9ca3af;

            animation: attzTyping 1.3s infinite ease-in-out;
        }

        .attenz-ai-typing-dots span:nth-child(2) {
            animation-delay: 0.15s;
        }

        .attenz-ai-typing-dots span:nth-child(3) {
            animation-delay: 0.30s;
        }

        @keyframes attzTyping {

            0%,
            60%,
            100% {
                transform: translateY(0);
                opacity: 0.45;
            }

            30% {
                transform: translateY(-4px);
                opacity: 1;
            }
        }

        /* =========================================================
           FOOTER / INPUT
        ========================================================= */

        .attenz-ai-footer {
            padding: 11px 12px 12px;

            background: #ffffff;

            border-top: 1px solid #eef0f3;
        }

        .attenz-ai-input-wrap {
            display: flex;
            align-items: flex-end;
            gap: 8px;

            padding: 7px 7px 7px 13px;

            border: 1px solid #e5e7eb;
            border-radius: 16px;

            background: #f9fafb;

            transition:
                border-color 0.2s ease,
                box-shadow 0.2s ease;
        }

        .attenz-ai-input-wrap:focus-within {
            border-color: #93c5fd;

            box-shadow:
                0 0 0 3px rgba(37, 99, 235, 0.08);
        }

        .attenz-ai-input {
            flex: 1;

            min-width: 0;
            max-height: 90px;

            resize: none;

            border: 0;
            outline: 0;

            background: transparent;

            color: #111827;

            font-size: 13px;
            line-height: 19px;

            font-family: inherit;
        }

        .attenz-ai-input::placeholder {
            color: #9ca3af;
        }

        .attenz-ai-send {
            width: 38px;
            height: 38px;

            flex: 0 0 38px;

            border: 0;
            border-radius: 12px;

            display: flex;
            align-items: center;
            justify-content: center;

            background: #2563eb;
            color: #ffffff;

            cursor: pointer;

            transition:
                background 0.2s ease,
                transform 0.2s ease;
        }

        .attenz-ai-send:hover {
            background: #1d4ed8;
            transform: translateY(-1px);
        }

        .attenz-ai-send:disabled {
            opacity: 0.55;
            cursor: not-allowed;
            transform: none;
        }

        .attenz-ai-send svg {
            width: 17px;
            height: 17px;
        }

        .attenz-ai-footer-note {
            margin-top: 7px;

            text-align: center;

            color: #9ca3af;

            font-size: 10px;
            line-height: 14px;
        }

        /* =========================================================
           ERROR
        ========================================================= */

        .attenz-ai-error {
            display: none;

            margin: 0 4px 12px;

            padding: 9px 11px;

            border-radius: 10px;

            background: #fef2f2;
            border: 1px solid #fecaca;

            color: #b91c1c;

            font-size: 12px;
            line-height: 17px;
        }

        .attenz-ai-error.active {
            display: block;
        }

        /* =========================================================
           LOADING
        ========================================================= */

        .attenz-ai-loading {
            display: flex;
            align-items: center;
            justify-content: center;

            min-height: 120px;

            color: #9ca3af;

            font-size: 12px;
        }

        /* =========================================================
           MOBILE
        ========================================================= */

        @media (max-width: 575px) {

            #attenz-ai-widget {
                right: 14px;
                bottom: 14px;
            }

            .attenz-ai-button {
                width: 58px;
                height: 58px;
            }

            .attenz-ai-window {
                right: 0;
                bottom: 70px;

                width: calc(100vw - 28px);

                height: min(600px, calc(100vh - 95px));
                max-width: none;
                max-height: none;

                border-radius: 18px;
            }
        }

        /* =========================================================
           SMALL ANIMATION
        ========================================================= */

        @keyframes attzButtonPulse {
            0% {
                box-shadow:
                    0 10px 30px rgba(37, 99, 235, 0.30),
                    0 4px 10px rgba(0, 0, 0, 0.12);
            }

            50% {
                box-shadow:
                    0 10px 30px rgba(37, 99, 235, 0.30),
                    0 0 0 8px rgba(37, 99, 235, 0.08);
            }

            100% {
                box-shadow:
                    0 10px 30px rgba(37, 99, 235, 0.30),
                    0 4px 10px rgba(0, 0, 0, 0.12);
            }
        }

        .attenz-ai-button.pulse {
            animation: attzButtonPulse 2.5s infinite;
        }

        /* =========================================================
           GLOBAL DARK THEME SUPPORT FOR AI WIDGET
        ========================================================= */
        body.dashboard-dark #attenz-ai-widget {
            --ai-bg: #0f172a;
            --ai-text: #f1f5f9;
            --ai-muted: #94a3b8;
            --ai-border: rgba(148, 163, 184, 0.2);
            --ai-ai-bg: #1e293b;
        }

        body.dashboard-dark .attenz-ai-window {
            background: #0f172a;
            border-color: rgba(148, 163, 184, 0.22);
            box-shadow: 0 25px 70px rgba(0, 0, 0, 0.55);
        }

        body.dashboard-dark .attenz-ai-messages {
            background: #0b1324;
        }

        body.dashboard-dark .attenz-ai-welcome h4,
        body.dashboard-dark .attenz-ai-message-row.ai .attenz-ai-message {
            color: #f1f5f9;
        }

        body.dashboard-dark .attenz-ai-welcome p,
        body.dashboard-dark .attenz-ai-footer-note {
            color: #94a3b8;
        }

        body.dashboard-dark .attenz-ai-quick-btn {
            background: #1e293b;
            border-color: rgba(148, 163, 184, 0.25);
            color: #e2e8f0;
        }

        body.dashboard-dark .attenz-ai-quick-btn:hover {
            background: rgba(37, 99, 235, 0.25);
            border-color: #60a5fa;
            color: #ffffff;
        }

        body.dashboard-dark .attenz-ai-footer {
            background: #0f172a;
            border-top-color: rgba(148, 163, 184, 0.18);
        }

        body.dashboard-dark .attenz-ai-input {
            background: #1e293b;
            border-color: rgba(148, 163, 184, 0.25);
            color: #f1f5f9;
        }
    </style>


    @php
        $aiUser = auth()->user();
        $aiRawRoles = $aiUser->roles ?? [];
        if (is_string($aiRawRoles)) {
            $decodedRoles = json_decode($aiRawRoles, true);
            $aiRawRoles = json_last_error() === JSON_ERROR_NONE ? $decodedRoles : [$aiRawRoles];
        }
        $aiRoles = collect(is_array($aiRawRoles) ? $aiRawRoles : [])
            ->map(fn ($r) => strtolower(trim(is_array($r) ? ($r['name'] ?? ($r['role'] ?? '')) : (string) $r)))
            ->filter()
            ->unique()
            ->values();

        $aiPrimaryRole = $aiRoles->first() ?? 'employee';
        $aiRoleLabel = $aiRoles->isNotEmpty()
            ? $aiRoles->map(fn ($r) => ucwords($r))->take(2)->implode(', ')
            : 'Employee';

        if ($aiRoles->contains('admin')) {
            $aiQuickPrompts = [
                ['label' => 'Admin capabilities', 'msg' => 'What modules and admin controls can I manage in AttenZ as Admin?'],
                ['label' => 'Attendance settings', 'msg' => 'How do I configure Attendance Settings and User Attendance Settings?'],
                ['label' => 'Timesheet reports', 'msg' => 'How can I view and export Timesheet Summary and Status Reports?'],
            ];
            $aiWelcomeText = 'Ask about system settings, approvals, payroll, timesheet reports, user management, or HR workflows.';
        } elseif ($aiRoles->contains('it admin')) {
            $aiQuickPrompts = [
                ['label' => 'Face & device approvals', 'msg' => 'How do I review and approve pending Face Recognition and Mobile Device requests?'],
                ['label' => 'Biometric & devices', 'msg' => 'How do I manage biometric devices and technical configurations?'],
                ['label' => 'API & access setup', 'msg' => 'What technical and access management features are available for IT Admin?'],
            ];
            $aiWelcomeText = 'Ask about device approvals, face recognition requests, biometric setup, permissions, or APIs.';
        } elseif ($aiRoles->contains('hr')) {
            $aiQuickPrompts = [
                ['label' => 'HR & onboarding', 'msg' => 'How do I manage employee onboarding, HR Corner, and policies?'],
                ['label' => 'Leave & attendance', 'msg' => 'How do I review attendance workflows, leave requests, and violations?'],
                ['label' => 'Payroll & reports', 'msg' => 'How do I check payroll settings and timesheet reports as HR?'],
            ];
            $aiWelcomeText = 'Ask about onboarding, HR Corner, policies, attendance, leave workflows, or employee records.';
        } elseif ($aiRoles->contains('manager')) {
            $aiQuickPrompts = [
                ['label' => 'Team approvals', 'msg' => 'How do I approve team Leave, WFH, On Duty, and Comp Off requests?'],
                ['label' => 'Team timesheets', 'msg' => 'How do I review and approve my team weekly timesheets?'],
                ['label' => 'Team attendance', 'msg' => 'How can I track my team attendance and reports?'],
            ];
            $aiWelcomeText = 'Ask about team approvals, weekly timesheets, team attendance, leave, WFH, and Comp Off.';
        } elseif ($aiRoles->contains('accounts')) {
            $aiQuickPrompts = [
                ['label' => 'Payroll & salary', 'msg' => 'How do I manage employee salary structures and payroll settings?'],
                ['label' => 'Expenses & advances', 'msg' => 'How do I review and approve employee expense and advance requests?'],
                ['label' => 'Accounts workflows', 'msg' => 'What financial workflows can I access as Accounts?'],
            ];
            $aiWelcomeText = 'Ask about payroll, salary structures, TDS/deductions, expenses, advances, and accounts workflows.';
        } else {
            $aiQuickPrompts = [
                ['label' => 'Submit timesheet', 'msg' => 'How do I create and submit my weekly timesheet?'],
                ['label' => 'Apply Leave / WFH', 'msg' => 'How do I apply for Leave, WFH, On Duty, or Comp Off?'],
                ['label' => 'My attendance & profile', 'msg' => 'How can I check my attendance logs, notifications, and profile?'],
            ];
            $aiWelcomeText = 'Ask about your attendance, weekly timesheets, leave, WFH, Comp Off, or notifications.';
        }
    @endphp

    <div id="attenz-ai-widget">

        {{-- =====================================================
         CHAT WINDOW
    ====================================================== --}}

        <div class="attenz-ai-window" id="attenzAiWindow" aria-hidden="true">

            {{-- HEADER --}}
            <div class="attenz-ai-header">

                <div class="attenz-ai-header-left">

                    <div class="attenz-ai-avatar">

                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                            <path d="M12 3a8 8 0 0 0-8 8v1a3 3 0 0 0 3 3h1v-5H7" stroke-linecap="round"
                                stroke-linejoin="round" />
                            <path d="M12 3a8 8 0 0 1 8 8v1a3 3 0 0 1-3 3h-1v-5h1" stroke-linecap="round"
                                stroke-linejoin="round" />
                            <path d="M8 17c1.1 1.3 2.4 2 4 2s2.9-.7 4-2" stroke-linecap="round" />
                            <path d="M9 11h.01M15 11h.01" stroke-linecap="round" stroke-width="2.5" />
                        </svg>

                    </div>

                    <div class="attenz-ai-header-info">

                        <h3 class="attenz-ai-title">
                            AttenZ AI
                            <span class="attenz-ai-role-badge">{{ $aiRoleLabel }}</span>
                        </h3>

                        <div class="attenz-ai-status">
                            <span class="attenz-ai-status-dot"></span>
                            <span>Online · Role-Aware Assistant</span>
                        </div>

                    </div>

                </div>


                <div class="attenz-ai-header-actions">

                    {{-- Clear --}}
                    <button type="button" class="attenz-ai-header-btn" id="attenzAiClear" title="Clear chat"
                        aria-label="Clear chat">

                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                            <path d="M3 6h18" stroke-linecap="round" />
                            <path d="M8 6V4h8v2" stroke-linecap="round" />
                            <path d="m19 6-1 14H6L5 6" stroke-linejoin="round" />
                        </svg>

                    </button>


                    {{-- Close --}}
                    <button type="button" class="attenz-ai-header-btn" id="attenzAiClose" title="Close"
                        aria-label="Close chat">

                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M6 6l12 12M18 6 6 18" stroke-linecap="round" />
                        </svg>

                    </button>

                </div>

            </div>


            {{-- =================================================
             MESSAGES
        ================================================== --}}

            <div class="attenz-ai-messages" id="attenzAiMessages">

                {{-- Welcome --}}
                <div class="attenz-ai-welcome" id="attenzAiWelcome">

                    <div class="attenz-ai-welcome-icon">

                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                            <path d="M12 3a8 8 0 0 0-8 8v1a3 3 0 0 0 3 3h1v-5H7" stroke-linecap="round"
                                stroke-linejoin="round" />

                            <path d="M12 3a8 8 0 0 1 8 8v1a3 3 0 0 1-3 3h-1v-5h1" stroke-linecap="round"
                                stroke-linejoin="round" />

                            <path d="M8 17c1.1 1.3 2.4 2 4 2s2.9-.7 4-2" stroke-linecap="round" />

                            <path d="M9 11h.01M15 11h.01" stroke-linecap="round" stroke-width="2.5" />
                        </svg>

                    </div>

                    <h4>
                        How can I help you{{ $aiUser ? ', ' . explode(' ', trim($aiUser->name))[0] : '' }}?
                    </h4>

                    <p>
                        {{ $aiWelcomeText }}
                    </p>

                </div>


                {{-- Quick Questions (Role-Wise) --}}
                <div class="attenz-ai-quick" id="attenzAiQuick">

                    @foreach ($aiQuickPrompts as $qp)
                        <button type="button" class="attenz-ai-quick-btn" data-message="{{ $qp['msg'] }}">
                            {{ $qp['label'] }}
                        </button>
                    @endforeach

                </div>


                {{-- Error --}}
                <div class="attenz-ai-error" id="attenzAiError"></div>


                {{-- Dynamic Messages --}}
                <div id="attenzAiMessageList"></div>


                {{-- Typing --}}
                <div class="attenz-ai-typing" id="attenzAiTyping">

                    <div class="attenz-ai-typing-bubble">

                        <div class="attenz-ai-typing-dots">
                            <span></span>
                            <span></span>
                            <span></span>
                        </div>

                    </div>

                </div>

            </div>


            {{-- =================================================
             FOOTER
        ================================================== --}}

            <div class="attenz-ai-footer">

                <form id="attenzAiForm">

                    @csrf

                    <div class="attenz-ai-input-wrap">

                        <textarea id="attenzAiInput" class="attenz-ai-input" rows="1" maxlength="5000" placeholder="Ask AttenZ AI..."
                            autocomplete="off"></textarea>


                        <button type="submit" class="attenz-ai-send" id="attenzAiSend" title="Send message"
                            aria-label="Send message">

                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M22 2 11 13" stroke-linecap="round" stroke-linejoin="round" />

                                <path d="m22 2-7 20-4-9-9-4Z" stroke-linejoin="round" />
                            </svg>

                        </button>

                    </div>

                </form>


                <div class="attenz-ai-footer-note">
                    Powered by AttenZ AI · Local AI Assistant
                </div>

            </div>

        </div>


        {{-- =====================================================
         FLOATING BUTTON
    ====================================================== --}}

        <button type="button" class="attenz-ai-button pulse" id="attenzAiButton" aria-label="Open AttenZ AI"
            title="Chat with AttenZ AI">

            <span class="attenz-ai-notification"></span>

            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                <path
                    d="M20 11.5a7.5 7.5 0 0 1-7.5 7.5H8l-4 2v-5.2A7.5 7.5 0 0 1 4.5 8.5 7.5 7.5 0 0 1 12 4h1a7.5 7.5 0 0 1 7 7.5Z"
                    stroke-linejoin="round" />

                <path d="M8 10h.01M12 10h.01M16 10h.01" stroke-linecap="round" stroke-width="2.5" />
            </svg>

        </button>

    </div>


    <script>
        (function() {

            "use strict";


            /* =========================================================
               ELEMENTS
            ========================================================= */

            const widget = document.getElementById('attenz-ai-widget');

            if (!widget) {
                return;
            }

            const button = document.getElementById('attenzAiButton');
            const windowEl = document.getElementById('attenzAiWindow');
            const closeBtn = document.getElementById('attenzAiClose');
            const clearBtn = document.getElementById('attenzAiClear');

            const form = document.getElementById('attenzAiForm');
            const input = document.getElementById('attenzAiInput');
            const sendBtn = document.getElementById('attenzAiSend');

            const messages = document.getElementById('attenzAiMessages');
            const messageList = document.getElementById('attenzAiMessageList');

            const welcome = document.getElementById('attenzAiWelcome');
            const quick = document.getElementById('attenzAiQuick');

            const typing = document.getElementById('attenzAiTyping');
            const errorBox = document.getElementById('attenzAiError');


            /* =========================================================
               STATE
            ========================================================= */

            let isSending = false;
            let historyLoaded = false;
            let awaitingSalesEmail = false;
            let salesEnquiryStarted = false;
            const isAuthenticated = @json(auth()->check());


            /* =========================================================
               OPEN / CLOSE
            ========================================================= */

            function openChat() {

                windowEl.classList.add('active');

                windowEl.setAttribute('aria-hidden', 'false');

                button.classList.remove('pulse');

                setTimeout(function() {

                    input.focus();

                    scrollToBottom();

                }, 200);


                if (!historyLoaded) {
                    if (isAuthenticated) {
                        loadHistory();
                    } else {
                        // Guests can use the public chatbot, but must not load private chat history.
                        historyLoaded = true;
                    }
                }
            }


            function closeChat() {

                windowEl.classList.remove('active');

                windowEl.setAttribute('aria-hidden', 'true');

            }


            button.addEventListener('click', function() {

                if (windowEl.classList.contains('active')) {
                    closeChat();
                } else {
                    openChat();
                }

            });


            closeBtn.addEventListener('click', function() {

                closeChat();

            });


            /* =========================================================
               ESC CLOSE
            ========================================================= */

            document.addEventListener('keydown', function(event) {

                if (event.key === 'Escape') {

                    if (windowEl.classList.contains('active')) {

                        closeChat();

                    }

                }

            });


            /* =========================================================
               HELPERS
            ========================================================= */

            function escapeHtml(value) {

                const div = document.createElement('div');

                div.textContent = value ?? '';

                return div.innerHTML;

            }


            function formatMessage(value) {

                let text = escapeHtml(value);

                text = text.replace(/\n/g, '<br>');

                return text;

            }


            function getTime() {

                return new Date().toLocaleTimeString([], {
                    hour: '2-digit',
                    minute: '2-digit'
                });

            }


            function scrollToBottom() {

                messages.scrollTop = messages.scrollHeight;

            }


            function showError(message) {

                errorBox.textContent = message;

                errorBox.classList.add('active');

            }


            function hideError() {

                errorBox.textContent = '';

                errorBox.classList.remove('active');

            }


            /* =========================================================
               ADD MESSAGE
            ========================================================= */

            function addMessage(sender, message, time = null) {

                const row = document.createElement('div');

                row.className =
                    'attenz-ai-message-row ' +
                    (sender === 'user' ? 'user' : 'ai');


                const bubble = document.createElement('div');

                bubble.className = 'attenz-ai-message';


                const content = document.createElement('div');

                content.innerHTML = formatMessage(message);


                const timeEl = document.createElement('div');

                timeEl.className = 'attenz-ai-message-time';

                timeEl.textContent = time || getTime();


                bubble.appendChild(content);

                bubble.appendChild(timeEl);

                row.appendChild(bubble);

                messageList.appendChild(row);


                welcome.style.display = 'none';

                quick.style.display = 'none';


                scrollToBottom();

            }


            /* =========================================================
               LOAD HISTORY
            ========================================================= */

            async function loadHistory() {

                try {

                    const response = await fetch(
                        "{{ route('chatboard.history') }}", {
                            method: 'GET',

                            headers: {
                                'Accept': 'application/json',
                                'X-Requested-With': 'XMLHttpRequest'
                            },

                            credentials: 'same-origin'
                        }
                    );


                    if (!response.ok) {

                        throw new Error(
                            'Unable to load chat history.'
                        );

                    }


                    const data = await response.json();


                    if (
                        data.success &&
                        Array.isArray(data.messages)
                    ) {

                        data.messages.forEach(function(item) {

                            addMessage(
                                item.sender,
                                item.message,
                                item.time
                            );

                        });

                    }


                    historyLoaded = true;

                } catch (error) {

                    console.error(
                        'AttenZ AI history error:',
                        error
                    );

                    historyLoaded = true;

                }

            }


            /* =========================================================
               SEND MESSAGE
            ========================================================= */

            async function sendMessage(message) {

                message = message.trim();

                if (!message || isSending) {
                    return;
                }

                hideError();

                // Public visitor sales flow: ask for an email first, then show AttenZ modules.
                // Authenticated users continue to use the existing chatbot flow.
                if (!isAuthenticated && awaitingSalesEmail) {
                    addMessage('user', message);
                    input.value = '';
                    autoResize();

                    const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                    if (!emailPattern.test(message)) {
                        addMessage('ai', 'Please enter a valid email address (for example, name@gmail.com).');
                        return;
                    }

                    isSending = true;
                    sendBtn.disabled = true;
                    input.disabled = true;
                    typing.classList.add('active');

                    try {
                        const response = await fetch("{{ route('chatboard.sales-modules') }}", {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'Accept': 'application/json',
                                'X-Requested-With': 'XMLHttpRequest',
                                'X-CSRF-TOKEN': "{{ csrf_token() }}"
                            },
                            credentials: 'same-origin',
                            body: JSON.stringify({ email: message })
                        });

                        const data = await response.json();

                        if (!response.ok || !data.success) {
                            throw new Error(data.message || 'Unable to load AttenZ modules. Please try again.');
                        }

                        awaitingSalesEmail = false;
                        addMessage('ai', 'Thanks! Here are the available AttenZ modules:\n\n' +
                            (Array.isArray(data.modules) && data.modules.length
                                ? data.modules.map(function(module, index) {
                                    return (index + 1) + '. ' + module.name +
                                        (module.remarks ? '\n   ' + module.remarks : '');
                                }).join('\n\n')
                                : 'No AttenZ modules are currently available.'));
                    } catch (error) {
                        console.error('AttenZ sales modules error:', error);
                        showError(error.message || 'Something went wrong. Please try again.');
                        // Keep the email step active so the visitor can retry.
                        awaitingSalesEmail = true;
                    } finally {
                        typing.classList.remove('active');
                        isSending = false;
                        sendBtn.disabled = false;
                        input.disabled = false;
                        input.focus();
                        scrollToBottom();
                    }
                    return;
                }

                // Start the sales enquiry flow only for website guests.
                const salesIntentPattern = /\b(sales|pricing|price|demo|quotation|quote|buy|purchase|sales enquiry|sales inquiry|contact sales|product modules|available modules)\b/i;
                if (!isAuthenticated && !salesEnquiryStarted && salesIntentPattern.test(message)) {
                    addMessage('user', message);
                    input.value = '';
                    autoResize();
                    salesEnquiryStarted = true;
                    awaitingSalesEmail = true;
                    addMessage('ai', 'Sure! I can show you the available AttenZ modules. Please enter your email address to continue.');
                    return;
                }

                addMessage('user', message);
                input.value = '';
                autoResize();

                isSending = true;
                sendBtn.disabled = true;
                input.disabled = true;
                typing.classList.add('active');
                scrollToBottom();

                try {
                    const response = await fetch(
                        "{{ route('chatboard.send') }}", {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'Accept': 'application/json',
                                'X-Requested-With': 'XMLHttpRequest',
                                'X-CSRF-TOKEN': "{{ csrf_token() }}"
                            },
                            credentials: 'same-origin',
                            body: JSON.stringify({ message: message })
                        }
                    );

                    let data = null;
                    try {
                        data = await response.json();
                    } catch (jsonError) {
                        throw new Error('Invalid response from server.');
                    }

                    if (!response.ok || !data.success) {
                        throw new Error(
                            data.message ||
                            data.error ||
                            'Unable to get a response from AttenZ AI.'
                        );
                    }

                    addMessage('ai', data.reply || 'No response received.', data.time || null);
                } catch (error) {
                    console.error('AttenZ AI send error:', error);
                    showError(error.message || 'Something went wrong. Please try again.');
                } finally {
                    typing.classList.remove('active');
                    isSending = false;
                    sendBtn.disabled = false;
                    input.disabled = false;
                    input.focus();
                    scrollToBottom();
                }
            }


            /* =========================================================
               FORM SUBMIT
            ========================================================= */

            form.addEventListener('submit', function(event) {

                event.preventDefault();

                sendMessage(input.value);

            });


            /* =========================================================
               ENTER TO SEND
               SHIFT + ENTER = NEW LINE
            ========================================================= */

            input.addEventListener('keydown', function(event) {

                if (
                    event.key === 'Enter' &&
                    !event.shiftKey
                ) {

                    event.preventDefault();

                    sendMessage(input.value);

                }

            });


            /* =========================================================
               AUTO RESIZE TEXTAREA
            ========================================================= */

            function autoResize() {

                input.style.height = 'auto';

                input.style.height =
                    Math.min(
                        input.scrollHeight,
                        90
                    ) + 'px';

            }


            input.addEventListener(
                'input',
                autoResize
            );


            /* =========================================================
               QUICK QUESTIONS
            ========================================================= */

            document
                .querySelectorAll(
                    '.attenz-ai-quick-btn'
                )
                .forEach(function(btn) {

                    btn.addEventListener(
                        'click',
                        function() {

                            const message =
                                this.getAttribute(
                                    'data-message'
                                );

                            sendMessage(message);

                        }
                    );

                });


            /* =========================================================
               CLEAR CHAT
            ========================================================= */

            clearBtn.addEventListener(
                'click',
                async function() {

                    const confirmed = confirm(
                        'Clear the chat window?'
                    );


                    if (!confirmed) {
                        return;
                    }


                    messageList.innerHTML = '';

                    hideError();


                    welcome.style.display = '';

                    quick.style.display = '';


                    /*
                     * This only clears the widget display.
                     *
                     * Existing database history remains available
                     * to the ChatboardController.
                     *
                     * The current controller does not have a
                     * delete-history endpoint.
                     */


                    scrollToBottom();

                }
            );


            /* =========================================================
               INITIAL STATE
            ========================================================= */

            autoResize();

        })
        ();
    </script>