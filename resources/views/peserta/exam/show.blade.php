<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="manifest" href="/manifest.json">
    <meta name="theme-color" content="#1db349">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
    <title>Ujian - {{ $session->round->name }}</title>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800;900&display=swap"
        rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
    <style>
        :root {
            --kinetic-orange: #f59e0b;
            --kinetic-blue: #10b981;
            --kinetic-dark: #064e3b;
            --kinetic-gray: #475569;
            --kinetic-light: #f0fdf4;
            --kinetic-white: #ffffff;
            --shadow-float: 0 10px 30px rgba(0, 0, 0, 0.05);
            --color-primary: #10b981;
            --color-surface: #ffffff;
            --color-surface-soft: #f8fafc;
            --color-border: #e2e8f0;
            --color-text-primary: #0f172a;
            --color-text-secondary: #475569;
            --color-text-tertiary: #94a3b8;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Manrope', sans-serif;
            background: var(--kinetic-light);
            color: var(--kinetic-dark);
            min-height: 100vh;
            user-select: none;
            -webkit-user-select: none;
        }

        .exam-layout {
            display: flex;
            height: 100vh;
        }

        /* Sidebar */
        .exam-sidebar {
            width: 300px;
            background: var(--kinetic-white);
            border-right: 1px solid rgba(0, 0, 0, 0.05);
            display: flex;
            flex-direction: column;
            overflow: hidden;
            box-shadow: var(--shadow-float);
            z-index: 20;
        }

        .sidebar-header {
            padding: 16px 20px;
            border-bottom: 1px solid rgba(0, 0, 0, 0.05);
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .sidebar-logo-img {
            height: 32px;
            object-fit: contain;
        }

        .sidebar-logo-text {
            font-size: 13px;
            font-weight: 900;
            color: var(--kinetic-dark);
            letter-spacing: -.5px;
            line-height: 1.2;
        }

        .sidebar-logo-sub {
            font-size: 10px;
            color: var(--kinetic-gray);
            font-weight: 600;
        }

        /* Exam Banner Slideshow */
        .exam-banner-slider {
            position: relative;
            overflow: hidden;
            width: 100%;
            padding: 4px 20px 16px;
        }

        .exam-banner-track {
            display: flex;
            transition: transform .5s cubic-bezier(.4, 0, .2, 1);
            will-change: transform;
        }

        .exam-banner-slide {
            width: 100%;
            min-width: 100%;
            max-width: 100%;
            flex-shrink: 0;
            padding-bottom: 16px;
        }

        .exam-banner-slide img {
            width: 100% !important;
            display: block !important;
            border-radius: 12px !important;
            aspect-ratio: 16/9 !important;
            object-fit: cover !important;
            box-shadow: var(--shadow-float);
        }

        .exam-banner-dots {
            position: absolute;
            bottom: 0px;
            left: 50%;
            transform: translateX(-50%);
            display: flex;
            gap: 5px;
        }

        .exam-banner-dot {
            width: 5px;
            height: 5px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.5);
            transition: .3s;
            cursor: pointer;
        }

        .exam-banner-dot.active {
            background: #fff;
            transform: scale(1.4);
        }

        .timer-box {
            padding: 16px 20px;
            display: flex;
            flex-direction: column;
            align-items: center;
            border-bottom: 1px solid rgba(0, 0, 0, 0.05);
            background: transparent;
        }

        .timer-label {
            font-size: 10px;
            color: var(--kinetic-gray);
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 4px;
            background: #f1f5f9;
            padding: 4px 10px;
            border-radius: 100px;
        }

        .timer {
            font-size: 28px;
            font-weight: 800;
            color: var(--kinetic-dark);
            font-family: 'Manrope', sans-serif;
            letter-spacing: -1px;
            line-height: 1;
        }

        .timer.danger {
            color: #dc2626;
            animation: pulse 1s infinite;
        }

        @keyframes pulse {

            0%,
            100% {
                opacity: 1
            }

            50% {
                opacity: 0.5
            }
        }

        .question-nav {
            flex: 1;
            overflow-y: auto;
            padding: 16px;
        }

        .question-nav-grid {
            display: grid;
            grid-template-columns: repeat(10, 1fr);
            gap: 4px;
        }

        .q-btn {
            width: 100%;
            aspect-ratio: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            background: var(--kinetic-light);
            border: 2px solid transparent;
            border-radius: 6px;
            color: var(--kinetic-gray);
            font-size: 11px;
            font-weight: 800;
            cursor: pointer;
            transition: .3s;
        }

        .q-btn:hover {
            background: var(--kinetic-white);
            border-color: #1db349;
            color: #1db349;
            transform: scale(1.05);
        }

        .q-btn.active {
            background: #fff;
            color: var(--kinetic-dark);
            border-color: var(--kinetic-dark);
            transform: scale(1.05);
        }

        .q-btn.answered {
            background: linear-gradient(135deg, #1db349, #a5cf36);
            color: var(--kinetic-white);
            border: none;
        }

        .q-btn.active.answered {
            background: var(--kinetic-dark);
            color: var(--kinetic-white);
            border: none;
            transform: scale(1.05);
        }

        .sidebar-footer {
            padding: 16px;
            border-top: 1px solid rgba(0, 0, 0, 0.05);
            background: var(--kinetic-white);
        }

        .sidebar-footer .stat {
            display: flex;
            justify-content: space-between;
            font-size: 12px;
            font-weight: 700;
            color: var(--kinetic-gray);
            margin-bottom: 6px;
        }

        /* Main Content */
        .exam-main {
            flex: 1;
            display: flex;
            flex-direction: column;
            overflow: hidden;
            position: relative;
        }

        .blob-1 {
            position: absolute;
            border-radius: 50%;
            filter: blur(80px);
            z-index: 0;
            opacity: 0.6;
            top: -10%;
            right: -10%;
            width: 40vw;
            height: 40vw;
            background: #e0f2fe;
        }

        .exam-topbar {
            padding: 16px 32px;
            border-bottom: 1px solid rgba(0, 0, 0, 0.05);
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: rgba(255, 255, 255, 0.8);
            backdrop-filter: blur(10px);
            z-index: 10;
        }

        .violation-counter {
            font-size: 12px;
            color: #dc2626;
            font-weight: 800;
            background: #fee2e2;
            padding: 6px 16px;
            border-radius: 100px;
        }

        .exam-content {
            flex: 1;
            overflow-y: auto;
            padding: 48px;
            max-width: 1000px;
            margin: 0 auto;
            width: 100%;
            z-index: 10;
            position: relative;
        }

        .question-card {
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.5);
            border-radius: 32px;
            padding: 48px;
            box-shadow: var(--shadow-float);
        }

        .q-number {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: var(--kinetic-light);
            color: var(--kinetic-blue);
            padding: 8px 20px;
            border-radius: 100px;
            font-size: 12px;
            font-weight: 800;
            margin-bottom: 32px;
        }

        .q-text {
            font-size: 20px;
            font-weight: 800;
            line-height: 1.6;
            margin-bottom: 40px;
            color: var(--kinetic-dark);
            letter-spacing: -0.5px;
        }

        .option-item {
            display: flex;
            align-items: flex-start;
            gap: 16px;
            padding: 20px 24px;
            background: var(--kinetic-white);
            border: 2px solid rgba(0, 0, 0, 0.05);
            border-radius: 16px;
            margin-bottom: 16px;
            cursor: pointer;
            transition: .3s;
            box-shadow: var(--shadow-float);
        }

        .option-item:hover {
            border-color: var(--kinetic-blue);
            transform: translateY(-2px);
        }

        .option-item.selected {
            border-color: var(--kinetic-blue);
            background: #eff6ff;
        }

        .option-radio {
            width: 24px;
            height: 24px;
            min-width: 24px;
            border: 2px solid rgba(0, 0, 0, 0.1);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-top: 2px;
            transition: .3s;
            background: var(--kinetic-white);
        }

        .option-item.selected .option-radio {
            border-color: var(--kinetic-blue);
        }

        .option-item.selected .option-radio::after {
            content: '';
            width: 12px;
            height: 12px;
            background: var(--kinetic-blue);
            border-radius: 50%;
        }

        .option-label {
            font-size: 16px;
            font-weight: 600;
            color: var(--kinetic-dark);
            line-height: 1.6;
        }

        .essay-textarea {
            width: 100%;
            padding: 24px;
            background: var(--kinetic-light);
            border: 2px solid rgba(0, 0, 0, 0.05);
            border-radius: 16px;
            color: var(--kinetic-dark);
            font-family: 'Manrope', sans-serif;
            font-size: 16px;
            font-weight: 500;
            resize: vertical;
            min-height: 200px;
            transition: .3s;
        }

        .essay-textarea:focus {
            outline: none;
            border-color: var(--kinetic-blue);
            background: var(--kinetic-white);
            box-shadow: 0 0 0 4px #e0f2fe;
        }

        .q-nav-btns {
            display: flex;
            justify-content: space-between;
            margin-top: 40px;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 14px 32px;
            border-radius: 100px;
            font-family: 'Manrope', sans-serif;
            font-weight: 800;
            font-size: 14px;
            cursor: pointer;
            border: none;
            transition: .3s;
        }

        .btn-blue {
            background: linear-gradient(135deg, #1db349, #a5cf36);
            color: var(--kinetic-white);
            box-shadow: 0 4px 15px rgba(29, 179, 73, 0.2);
        }

        .btn-blue:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(29, 179, 73, 0.4);
        }

        .btn-outline {
            background: var(--kinetic-white);
            color: var(--kinetic-gray);
            border: 2px solid rgba(0, 0, 0, 0.05);
        }

        .btn-outline:hover {
            border-color: var(--kinetic-dark);
            color: var(--kinetic-dark);
        }

        .btn-submit {
            background: linear-gradient(135deg, #1db349, #a5cf36);
            color: #fff;
            padding: 16px 40px;
            font-size: 15px;
            box-shadow: 0 4px 15px rgba(29, 179, 73, 0.2);
        }

        .btn-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(29, 179, 73, 0.4);
        }

        .save-indicator {
            font-size: 12px;
            font-weight: 700;
            color: var(--kinetic-gray);
            text-align: center;
            margin-top: 16px;
        }

        .save-indicator.saved {
            color: #10b981;
        }

        /* Warning Modal */
        .warning-overlay {
            display: none;
            position: fixed;
            inset: 0;
            z-index: 999;
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(10px);
            align-items: center;
            justify-content: center;
        }

        .warning-box {
            background: var(--kinetic-white);
            border: 2px solid #fee2e2;
            border-radius: 32px;
            padding: 48px;
            text-align: center;
            max-width: 500px;
            box-shadow: 0 40px 80px rgba(0, 0, 0, 0.1);
        }

        .warning-box h2 {
            color: #dc2626;
            font-size: 28px;
            font-weight: 900;
            margin-bottom: 16px;
            letter-spacing: -1px;
        }

        .warning-box p {
            font-size: 16px;
            color: var(--kinetic-gray);
            font-weight: 600;
            margin-bottom: 32px;
            line-height: 1.6;
        }

        @media(max-width:992px) {
            .exam-sidebar {
                display: none;
            }

            .exam-content {
                padding: 24px;
            }
        }

        @media(max-width:768px) {
            .exam-topbar {
                padding: 12px 16px;
            }
            .exam-topbar > span {
                font-size: 13px !important;
            }
            .exam-topbar > span i {
                font-size: 16px !important;
            }
            .exam-topbar > div {
                gap: 6px !important;
            }
            #syncBadge, .violation-counter {
                padding: 6px 10px !important;
                font-size: 11px !important;
            }
            
            .q-text {
                font-size: 16px;
                margin-bottom: 24px;
            }
            .option-item {
                padding: 16px 20px;
            }
            .option-label {
                font-size: 14px;
            }

            .q-nav-btns {
                flex-direction: row;
                gap: 8px;
                margin-top: 24px;
            }
            .btn {
                padding: 12px 16px;
                font-size: 12px;
                width: 100%;
                justify-content: center;
                white-space: nowrap;
            }
            .btn-submit {
                padding: 12px 16px;
                font-size: 12px;
                width: 100%;
                justify-content: center;
            }
        }
    </style>
</head>

<body>
    <!-- Sound effect for violation -->
    <audio id="warningSound" src="https://actions.google.com/sounds/v1/alarms/beep_short.ogg" preload="auto"></audio>
    <div class="exam-layout">
        {{-- Sidebar --}}
        <div class="exam-sidebar">
            {{-- Logo (Centered, No Box) --}}
            <div style="padding: 24px 20px 12px; text-align: center;">
                @php $examSiteLogo = \App\Models\WebSetting::get('site_logo'); @endphp
                @if($examSiteLogo)
                    <img src="{{ asset('storage/' . $examSiteLogo) }}" alt="Logo"
                        style="height: 36px; object-fit: contain; display: inline-block;">
                @else
                    <div style="display:inline-flex; align-items:center; justify-content:center; gap:8px;">
                        <div
                            style="width:28px;height:28px;background:linear-gradient(135deg,#15803d,#1db349);border-radius:7px;display:flex;align-items:center;justify-content:center;">
                            <i class="fas fa-bolt" style="color:#fff;font-size:12px;"></i>
                        </div>
                        <div class="sidebar-logo-text" style="text-align:left;">{{ $session->round->name }}</div>
                    </div>
                @endif
            </div>

            {{-- Banner Slideshow (desktop only) --}}
            @if($examBanners->count() > 0)
                <div class="exam-banner-slider" id="examBannerSlider">
                    <div class="exam-banner-track" id="examBannerTrack">
                        @foreach($examBanners as $eb)
                            <div class="exam-banner-slide">
                                <img src="{{ asset('storage/' . $eb->image_path) }}" alt="Banner {{ $loop->iteration }}"
                                    loading="lazy">
                            </div>
                        @endforeach
                    </div>
                    @if($examBanners->count() > 1)
                        <div class="exam-banner-dots" id="examBannerDots">
                            @foreach($examBanners as $i => $eb)
                                <div class="exam-banner-dot {{ $i == 0 ? 'active' : '' }}" data-idx="{{ $i }}"></div>
                            @endforeach
                        </div>
                    @endif
                </div>
            @endif
            <div class="timer-box">
                <div class="timer-label">Sisa Waktu</div>
                <div class="timer" id="timer">--:--</div>
            </div>
            <div class="question-nav">
                <div class="question-nav-grid">
                    @foreach($session->examQuestions as $i => $eq)
                        <button class="q-btn {{ $i == 0 ? 'active' : '' }} {{ $answers->has($eq->question_id) ? 'answered' : '' }}"
                            onclick="goToQuestion({{ $i }})" id="qbtn-{{ $i }}">
                            {{ $i + 1 }}
                        </button>
                    @endforeach
                </div>
            </div>
            <div class="sidebar-footer">
                <div class="stat"><span>Dijawab</span><span id="answeredCount"
                        style="color:var(--kinetic-blue)">{{ $answers->count() }}</span></div>
                <div class="stat"><span>Belum</span><span
                        id="unansweredCount">{{ $session->examQuestions->count() - $answers->count() }}</span></div>
                <div class="stat"><span>Total</span><span
                        style="color:var(--kinetic-dark)">{{ $session->examQuestions->count() }}</span></div>
            </div>
        </div>

        {{-- Main --}}
        <div class="exam-main">
            <div class="blob-1"></div>
            <div class="exam-topbar">
                <span style="font-size:14px;font-weight:800;color:var(--kinetic-dark)">
                    <i class="fas fa-user-circle"
                        style="color:var(--kinetic-blue);font-size:18px;margin-right:4px;vertical-align:middle;"></i>
                    {{ auth()->user()->name }}
                </span>
                <div style="display:flex;align-items:center;gap:12px;">
                    {{-- Sync Status Badge --}}
                    <span id="syncBadge"
                        style="font-size:11px;font-weight:700;color:#94a3b8;background:#f1f5f9;padding:5px 12px;border-radius:100px;cursor:pointer;"
                        onclick="syncNow(true)" title="Klik untuk sync manual">
                        <i class="fas fa-cloud"></i> Tersimpan lokal
                    </span>
                    @if($session->round->event->getSetting('anti_cheat_enabled', true))
                        <div class="violation-counter" id="violationCounter">
                            <i class="fas fa-shield-halved"></i> Pelanggaran: <span
                                id="vCount">{{ $session->violation_count }}</span>/{{ $session->round->auto_submit_threshold }}
                        </div>
                    @endif
                </div>
            </div>

            <div class="exam-content">
                @foreach($session->examQuestions as $i => $eq)
                    @php $question = $eq->question;
                    $answer = $answers->get($question->id); @endphp
                    <div class="question-card" id="question-{{ $i }}" style="{{ $i > 0 ? 'display:none' : '' }}">
                        <div class="q-number">
                            <i class="fas fa-{{ $question->isMultipleChoice() ? 'list-ul' : 'pen-nib' }}"></i>
                            Soal {{ $i + 1 }} / {{ $session->examQuestions->count() }}
                        </div>
                        <div class="q-text">{!! nl2br(e($question->content)) !!}</div>

                        @if($question->isMultipleChoice())
                            @php
                                $optionIds = $eq->shuffled_options ?? $question->options->pluck('id')->toArray();
                                $allOptions = $question->options->keyBy('id');
                            @endphp
                            @foreach($optionIds as $optId)
                                @php $opt = $allOptions->get($optId); @endphp
                                @if($opt)
                                    <div class="option-item {{ $answer && $answer->selected_option_id == $opt->id ? 'selected' : '' }}"
                                        onclick="selectOption({{ $question->id }}, {{ $opt->id }}, this)">
                                        <div class="option-radio"></div>
                                        <div class="option-label">{!! nl2br(e($opt->content)) !!}</div>
                                    </div>
                                @endif
                            @endforeach
                        @else
                            <textarea class="essay-textarea" id="essay-{{ $question->id }}"
                                placeholder="Tulis jawaban esai Anda di sini..."
                                oninput="saveEssayDebounced({{ $question->id }})">{{ $answer->essay_answer ?? '' }}</textarea>
                        @endif

                        <div class="q-nav-btns">
                            @if($i > 0)
                                <button class="btn btn-outline" onclick="goToQuestion({{ $i - 1 }})"><i
                                        class="fas fa-arrow-left"></i> Sebelumnya</button>
                            @else
                                <div></div>
                            @endif

                            @if($i < $session->examQuestions->count() - 1)
                                <button class="btn btn-blue" onclick="goToQuestion({{ $i + 1 }})">Selanjutnya <i
                                        class="fas fa-arrow-right"></i></button>
                            @else
                                <button class="btn btn-submit" onclick="confirmSubmit()"><i class="fas fa-paper-plane"></i>
                                    Selesai & Kumpulkan</button>
                            @endif
                        </div>
                        <div class="save-indicator" id="save-status-{{ $question->id }}"></div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    {{-- Warning Modal --}}
    <div class="warning-overlay" id="warningModal">
        <div class="warning-box">
            <h2><i class="fas fa-exclamation-triangle"></i> PERINGATAN</h2>
            <p id="warningText">Anda terdeteksi melakukan pelanggaran.</p>
            <button class="btn btn-blue" onclick="document.getElementById('warningModal').style.display='none'">Kembali
                ke Ujian</button>
        </div>
    </div>

    {{-- Submit Form --}}
    <form id="submitForm" method="POST" action="{{ route('peserta.exam.submit', $session->token) }}"
        style="display:none;">
        @csrf
    </form>

    {{-- Audio Peringatan --}}
    <audio id="warningSound" src="https://assets.mixkit.co/active_storage/sfx/2869/2869-preview.mp3"
        preload="auto"></audio>

    <script>
        // ══════════════════════════════════════════════════════════
        // KONFIGURASI
        // ══════════════════════════════════════════════════════════
        const TOKEN = "{{ $session->token }}";
        const SYNC_URL = "{{ route('peserta.exam.sync', $session->token) }}";
        const SAVE_URL = "{{ route('peserta.exam.save', $session->token) }}";
        const VIOLATION_URL = "{{ route('peserta.exam.violation', $session->token) }}";
        const CSRF = document.querySelector('meta[name="csrf-token"]').content;
        const LS_KEY = "exam_answers_" + TOKEN;
        const SYNC_INTERVAL_MS = 60000; // sync ke server tiap 60 detik

        let currentQ = 0;
        let totalQ = {{ $session->examQuestions->count() }};
        let remainingSeconds = {{ $session->getRemainingSeconds() }};
        let isSyncing = false;
        let syncTimer = null;

        // ══════════════════════════════════════════════════════════
        // LOCALSTORAGE — Single Source of Truth untuk jawaban
        // Tidak ada HTTP request saat klik opsi!
        // ══════════════════════════════════════════════════════════
        const LS = {
            get() {
                try { return JSON.parse(localStorage.getItem(LS_KEY) || '{}'); }
                catch (e) { return {}; }
            },
            set(data) {
                try { localStorage.setItem(LS_KEY, JSON.stringify(data)); }
                catch (e) { console.warn('localStorage full', e); }
            },
            saveAnswer(qid, optionId, essayAnswer) {
                const data = this.get();
                data[qid] = { question_id: qid };
                if (optionId !== null && optionId !== undefined) data[qid].option_id = optionId;
                if (essayAnswer !== null && essayAnswer !== undefined) data[qid].essay_answer = essayAnswer;
                this.set(data);
            },
            getAnsweredSet() {
                return new Set(Object.keys(this.get()).map(Number));
            },
            toArray() {
                return Object.values(this.get());
            },
            clear() {
                try { localStorage.removeItem(LS_KEY); } catch (e) { }
            }
        };

        // Inisialisasi answeredSet dari localStorage + data server
        const serverAnswered = {!! json_encode($answers->keys()->toArray()) !!};
        // Merge: server answers → localStorage (agar resume ujian benar)
        (function mergeServerAnswers() {
            const data = LS.get();
            @foreach($answers as $qid => $answer)
                    if (!data[{{ $qid }}]) {
                        data[{{ $qid }}] = {
                            question_id: {{ $qid }},
                            @if($answer->selected_option_id) option_id: {{ $answer->selected_option_id }}, @endif
                            @if($answer->essay_answer) essay_answer: {!! json_encode($answer->essay_answer) !!}, @endif
                        };
                }
            @endforeach
        LS.set(data);
        }) ();

        function getAnsweredSet() { return LS.getAnsweredSet(); }

        const questionIds = [
            @foreach($session->examQuestions as $eq) {{ $eq->question_id }}, @endforeach
        ];

        // ══════════════════════════════════════════════════════════
        // TIMER
        // ══════════════════════════════════════════════════════════
        function updateTimer() {
            if (remainingSeconds <= 0) {
                // Sync terakhir sebelum auto-submit
                syncNow().finally(() => document.getElementById('submitForm').submit());
                return;
            }
            remainingSeconds--;
            const h = String(Math.floor(remainingSeconds / 3600)).padStart(2, '0');
            const m = String(Math.floor((remainingSeconds % 3600) / 60)).padStart(2, '0');
            const s = String(remainingSeconds % 60).padStart(2, '0');
            const el = document.getElementById('timer');
            el.textContent = `${h}:${m}:${s}`;
            el.classList.toggle('danger', remainingSeconds < 300);
        }
        updateTimer();
        setInterval(updateTimer, 1000);

        // ══════════════════════════════════════════════════════════
        // NAVIGASI SOAL — 0 HTTP Request
        // ══════════════════════════════════════════════════════════
        function goToQuestion(idx) {
            const answeredSet = getAnsweredSet();
            if (idx > currentQ) {
                for (let i = 0; i < idx; i++) {
                    if (!answeredSet.has(questionIds[i])) {
                        if (typeof showAlert === 'function') {
                            showAlert('Peringatan!', 'Anda harus mengisi jawaban Soal No.' + (i + 1) + ' terlebih dahulu.', 'warning');
                        } else {
                            alert('Anda harus mengisi Soal No. ' + (i + 1) + ' terlebih dahulu.');
                        }
                        return;
                    }
                }
            }
            document.getElementById('question-' + currentQ).style.display = 'none';
            document.getElementById('question-' + idx).style.display = 'block';
            document.getElementById('qbtn-' + currentQ).classList.remove('active');
            document.getElementById('qbtn-' + idx).classList.add('active');
            currentQ = idx;
            updateNav();
        }

        // ══════════════════════════════════════════════════════════
        // SELECT OPSI — Simpan ke localStorage SAJA (0 HTTP!)
        // ══════════════════════════════════════════════════════════
        function selectOption(qid, oid, el) {
            // Hapus selected dari semua opsi soal ini
            el.parentElement.querySelectorAll('.option-item').forEach(o => o.classList.remove('selected'));
            el.classList.add('selected');

            // Simpan ke localStorage — instant, tanpa request
            LS.saveAnswer(qid, oid, null);

            // Update UI
            const qIdx = questionIds.indexOf(qid);
            if (qIdx >= 0) {
                document.getElementById('qbtn-' + qIdx).classList.add('answered');
            }
            updateNav();

            // Tunjukkan indikator lokal
            const statusEl = document.getElementById('save-status-' + qid);
            if (statusEl) {
                statusEl.textContent = '✓ Jawaban tersimpan lokal';
                statusEl.className = 'save-indicator saved';
            }
        }

        // ══════════════════════════════════════════════════════════
        // ESSAY — Debounce simpan ke localStorage
        // ══════════════════════════════════════════════════════════
        let essayTimers = {};
        function saveEssayDebounced(qid) {
            clearTimeout(essayTimers[qid]);
            essayTimers[qid] = setTimeout(() => {
                const val = document.getElementById('essay-' + qid).value;
                LS.saveAnswer(qid, null, val);
                const qIdx = questionIds.indexOf(qid);
                if (qIdx >= 0 && val.trim().length > 0) {
                    document.getElementById('qbtn-' + qIdx).classList.add('answered');
                }
                updateNav();
                const statusEl = document.getElementById('save-status-' + qid);
                if (statusEl) {
                    statusEl.textContent = '✓ Esai tersimpan lokal';
                    statusEl.className = 'save-indicator saved';
                }
            }, 1000);
        }

        // ══════════════════════════════════════════════════════════
        // SYNC KE SERVER — Bulk upsert, 1 request = semua jawaban
        // ══════════════════════════════════════════════════════════
        function syncNow(showStatus = false) {
            const answers = LS.toArray();
            if (answers.length === 0) return Promise.resolve({ synced: 0 });

            if (isSyncing) {
                return new Promise(resolve => {
                    const check = setInterval(() => {
                        if (!isSyncing) {
                            clearInterval(check);
                            syncNow(showStatus).then(resolve);
                        }
                    }, 500);
                });
            }

            isSyncing = true;
            if (showStatus) setSyncBadge('syncing');

            return fetch(SYNC_URL, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': CSRF,
                    'Accept': 'application/json'
                },
                body: JSON.stringify({ answers })
            })
                .then(r => {
                    if (!r.ok) {
                        throw new Error('HTTP status ' + r.status);
                    }
                    return r.json();
                })
                .then(data => {
                    if (data.synced >= 0) {
                        setSyncBadge('ok', data.synced_at);
                    }
                    return data;
                })
                .catch(err => {
                    setSyncBadge('error');
                    console.warn('Sync gagal (akan dicoba lagi):', err);
                    return { error: true };
                })
                .finally(() => { isSyncing = false; });
        }

        function setSyncBadge(state, time) {
            const el = document.getElementById('syncBadge');
            if (!el) return;
            if (state === 'syncing') {
                el.innerHTML = '<i class="fas fa-sync fa-spin"></i> Menyinkron...';
                el.style.color = '#f59e0b';
            } else if (state === 'ok') {
                el.innerHTML = `<i class="fas fa-cloud-upload-alt"></i> Tersimpan ${time || ''}`;
                el.style.color = '#10b981';
            } else {
                el.innerHTML = '<i class="fas fa-exclamation-triangle"></i> Cek koneksi';
                el.style.color = '#dc2626';
            }
        }

        // Periodic sync tiap 60 detik
        syncTimer = setInterval(() => syncNow(true), SYNC_INTERVAL_MS);

        // Sync saat tab tidak aktif (visibilitychange) untuk keamanan
        document.addEventListener('visibilitychange', () => {
            if (document.hidden) syncNow();
        });

        // ══════════════════════════════════════════════════════════
        // NAVIGASI COUNTER
        // ══════════════════════════════════════════════════════════
        function updateNav() {
            const answered = getAnsweredSet().size;
            document.getElementById('answeredCount').textContent = answered;
            document.getElementById('unansweredCount').textContent = totalQ - answered;
        }
        updateNav(); // init

        // ══════════════════════════════════════════════════════════
        // SUBMIT — sync dulu, baru submit form
        // ══════════════════════════════════════════════════════════
        function confirmSubmit() {
            const unanswered = totalQ - getAnsweredSet().size;
            let msg = '<div style="text-align:left;line-height:1.6;font-size:14px;color:var(--color-text-secondary);">Apakah Anda yakin ingin mengumpulkan ujian? <b>Anda tidak bisa mengubah jawaban lagi setelah ini.</b></div>';
            if (unanswered > 0) {
                msg = `<div style="text-align:left;line-height:1.6;font-size:14px;color:var(--color-text-secondary);"><div style="background:#fef2f2;border:1px solid #fecaca;padding:12px;border-radius:12px;color:#dc2626;margin-bottom:12px;"><b>⚠️ Peringatan!</b><br>Masih ada <b>${unanswered} soal yang BELUM dijawab</b>.</div>Apakah Anda yakin ingin mengumpulkan ujian sekarang?</div>`;
            }
            showConfirm('Konfirmasi Kumpul', msg, unanswered > 0 ? 'danger' : 'info').then(res => {
                if (!res) return;
                // Sync semua jawaban dulu sebelum submit
                setSyncBadge('syncing');

                const btn = document.querySelector('.exam-footer-right .btn-primary');
                if (btn) btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Menyinkron...';

                syncNow().then(result => {
                    if (result.error) {
                        // Sync gagal (koneksi terputus atau server error)
                        showAlert('Koneksi Gagal', 'Gagal menyimpan jawaban terakhir ke server. Pastikan koneksi internet Anda stabil, lalu coba kumpulkan lagi.', 'danger');
                        if (btn) btn.innerHTML = '<i class="fas fa-paper-plane"></i> Selesai & Kumpulkan';
                    } else {
                        // Sync berhasil
                        LS.clear(); // bersihkan localStorage
                        document.getElementById('submitForm').submit();
                    }
                });
            });
        }

        /**
         * ══════════════════════════════════════════════════════════
         * VIOLATION SYSTEM
         * ══════════════════════════════════════════════════════════
         */
        @if($session->round->event->getSetting('anti_cheat_enabled', true))

            const VIOLATION_COOLDOWNS = {};
            const COOLDOWN_MS = {
                tab_switch: 2000,   // 2 detik antar pelanggaran pindah tab
                fullscreen_exit: 3000,
                copy_attempt: 1000,
                paste_attempt: 1000,
                right_click: 500,
                keyboard_shortcut: 500,
            };

            // Antrian jika request sedang berjalan
            let violationQueue = [];
            let violationInFlight = false;

            function flushQueue() {
                if (violationInFlight || violationQueue.length === 0) return;
                const type = violationQueue.shift();
                violationInFlight = true;

                fetch(VIOLATION_URL, {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': CSRF, 'Accept': 'application/json' },
                    body: JSON.stringify({ type }),
                    keepalive: true
                })
                    .then(r => r.json())
                    .then(data => {
                        if (data.recorded || data.total > 0) {
                            document.getElementById('vCount').innerText = data.total;

                            if (data.recorded) {
                                const audio = document.getElementById('warningSound');
                                if (audio) {
                                    audio.volume = 1.0;
                                    audio.play().catch(() => { });
                                }

                                if (typeof showAlert === 'function') {
                                    showAlert('⚠️ Terdeteksi Pelanggaran!', `Peringatan: Anda telah melakukan pelanggaran ke-${data.total} dari maksimal ${data.max}.`, 'warning');
                                }
                            }

                            if (data.auto_submit) {
                                syncNow().finally(() => { window.location.href = "{{ route('peserta.result', $session->id) }}"; });
                            }
                        }
                    })
                    .catch(err => console.error('Violation Error:', err))
                    .finally(() => {
                        violationInFlight = false;
                        // Proses antrian berikutnya dengan sedikit delay
                        setTimeout(flushQueue, 300);
                    });
            }

            function reportViolation(type) {
                const now = Date.now();
                const cooldown = COOLDOWN_MS[type] ?? 1000;
                const lastTime = VIOLATION_COOLDOWNS[type] || 0;

                // Jika masih dalam cooldown untuk tipe ini, abaikan
                if (now - lastTime < cooldown) return;
                VIOLATION_COOLDOWNS[type] = now;

                // Masukkan ke antrian dan flush
                violationQueue.push(type);
                flushQueue();
            }

            // ─── Tab Switch / Screen Switch (Paling Penting) ───────────
            document.addEventListener('visibilitychange', () => {
                if (document.hidden) reportViolation('tab_switch');
            });

            // Deteksi kuat saat user keluar dari app/tab (khususnya Safari iOS & Mobile)
            window.addEventListener('pagehide', () => {
                reportViolation('tab_switch');
            });

            // Window blur (Alt+Tab, click di luar window, notifikasi HP)
            window.addEventListener('blur', () => {
                reportViolation('tab_switch');
            });

            // Fullscreen exit
            document.addEventListener('fullscreenchange', () => {
                if (!document.fullscreenElement) reportViolation('fullscreen_exit');
            });
            document.addEventListener('webkitfullscreenchange', () => {
                if (!document.webkitFullscreenElement) reportViolation('fullscreen_exit');
            });

            document.addEventListener('copy', e => { e.preventDefault(); reportViolation('copy_attempt'); });
            document.addEventListener('paste', e => { e.preventDefault(); reportViolation('paste_attempt'); });
            document.addEventListener('contextmenu', e => { e.preventDefault(); reportViolation('right_click'); });
            document.addEventListener('keydown', e => {
                if ((e.ctrlKey || e.metaKey) && ['c', 'v', 'x', 'p', 's', 'u'].includes(e.key.toLowerCase())) {
                    e.preventDefault(); reportViolation('keyboard_shortcut');
                }
                if (e.key === 'F12') { e.preventDefault(); reportViolation('keyboard_shortcut'); }
            });
        @else
            console.log("Anti-cheat disabled for this event.");
        @endif

        // Fullscreen on load
        document.addEventListener('DOMContentLoaded', () => {
            if (document.documentElement.requestFullscreen) {
                document.documentElement.requestFullscreen().catch(() => { });
            }
            updateNav();

            // Unlock audio autoplay on first click
            let audioUnlocked = false;
            document.body.addEventListener('click', function() {
                if (!audioUnlocked) {
                    const audio = document.getElementById('warningSound');
                    if (audio) {
                        audio.play().then(() => {
                            audio.pause();
                            audio.currentTime = 0;
                            audioUnlocked = true;
                        }).catch(() => {});
                    }
                }
            }, { once: true });

            // Init Banner Slideshow
            @if($examBanners->count() > 1)
                const track = document.getElementById('examBannerTrack');
                const dots = document.querySelectorAll('.exam-banner-dot');
                const totalSlides = {{ $examBanners->count() }};
                let currentSlide = 0;

                setInterval(() => {
                    currentSlide = (currentSlide + 1) % totalSlides;
                    track.style.transform = `translateX(-${currentSlide * 100}%)`;
                    dots.forEach((dot, idx) => {
                        dot.classList.toggle('active', idx === currentSlide);
                    });
                }, 3000);
            @endif
        });

        // Service Worker Registration for PWA
        if ('serviceWorker' in navigator) {
            window.addEventListener('load', () => {
                navigator.serviceWorker.register('/sw.js').then(reg => {
                    console.log('SW registered:', reg.scope);
                }).catch(err => console.log('SW error:', err));
            });
        }
    </script>
    <x-modal-confirm />
</body>

</html>
