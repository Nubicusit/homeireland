@extends('layouts.admin.main')
@section('content')

<!-- Quill Rich Text Editor Stylesheet (Local) -->
<link href="{{ asset('dashboard/assets/quill.snow.css') }}" rel="stylesheet">

<style>
    /* Modern Dashboard Styling for Policy Management */
    .policy-card {
        border: none;
        border-radius: 12px;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
        background: #fff;
        margin-bottom: 30px;
    }

    .policy-tabs-nav {
        border-bottom: 2px solid #eef2f6;
        padding: 10px 20px 0;
        background: #fafbfc;
        border-top-left-radius: 12px;
        border-top-right-radius: 12px;
        display: flex;
        flex-wrap: wrap;
        list-style: none;
        margin: 0;
    }

    .policy-tabs-nav .nav-item {
        margin-bottom: -2px;
    }

    .policy-tabs-nav .nav-link {
        border: none;
        padding: 12px 20px;
        font-size: 0.95rem;
        font-weight: 600;
        color: #5a6a85;
        border-radius: 8px 8px 0 0;
        margin-right: 6px;
        transition: all 0.2s ease-in-out;
        display: inline-flex;
        align-items: center;
        text-decoration: none;
        cursor: pointer;
    }

    .policy-tabs-nav .nav-link:hover {
        color: #e50914;
        background: rgba(229, 9, 20, 0.05);
        text-decoration: none;
    }

    .policy-tabs-nav .nav-link.active {
        color: #e50914;
        background: #fff;
        border-bottom: 3px solid #e50914;
        font-weight: 700;
        box-shadow: 0 -2px 6px rgba(0, 0, 0, 0.02);
    }

    .policy-tabs-nav .nav-link .badge-counter {
        font-size: 0.75rem;
        padding: 3px 8px;
        border-radius: 12px;
        margin-left: 8px;
        font-weight: 600;
        background: #eef2f6;
        color: #64748b;
    }

    .policy-tabs-nav .nav-link.active .badge-counter {
        background: #fee2e2;
        color: #dc2626;
    }

    .tab-pane-container {
        padding: 25px 25px 15px;
    }

    .editor-section-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 16px;
        flex-wrap: wrap;
        gap: 10px;
    }

    .editor-section-header h4 {
        margin: 0;
        font-size: 1.25rem;
        font-weight: 700;
        color: #1e293b;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .editor-section-header p {
        margin: 4px 0 0;
        color: #64748b;
        font-size: 0.88rem;
    }

    .editor-stats {
        display: flex;
        gap: 15px;
        font-size: 0.82rem;
        color: #64748b;
        background: #f8fafc;
        padding: 6px 14px;
        border-radius: 20px;
        border: 1px solid #e2e8f0;
    }

    .editor-stats span strong {
        color: #1e293b;
    }

    /* Quill Toolbar & Editor Styling */
    .quill-wrapper {
        border-radius: 10px;
        overflow: hidden;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.04);
    }

    .ql-toolbar.ql-snow {
        background: #f8fafc !important;
        border: 1px solid #cbd5e1 !important;
        border-top-left-radius: 10px !important;
        border-top-right-radius: 10px !important;
        padding: 10px 14px !important;
    }

    .ql-container.ql-snow {
        border: 1px solid #cbd5e1 !important;
        border-top: none !important;
        border-bottom-left-radius: 10px !important;
        border-bottom-right-radius: 10px !important;
        background: #fff !important;
        font-family: inherit !important;
    }

    .ql-editor {
        min-height: 380px !important;
        padding: 22px !important;
        font-size: 0.96rem !important;
        line-height: 1.8 !important;
        color: #1e293b !important;
    }

    .ql-editor p {
        margin-bottom: 1.1rem !important;
    }

    .ql-editor strong, .ql-editor b {
        font-weight: 700 !important;
        color: #0f172a !important;
    }

    .ql-editor h1, .ql-editor h2, .ql-editor h3, .ql-editor h4 {
        font-weight: 700 !important;
        margin-top: 1.4rem !important;
        margin-bottom: 0.7rem !important;
        color: #0f172a !important;
    }

    .ql-editor ul, .ql-editor ol {
        padding-left: 24px !important;
        margin-bottom: 1.1rem !important;
    }

    .ql-editor li {
        margin-bottom: 0.4rem !important;
    }

    .ql-editor blockquote {
        border-left: 4px solid #e50914 !important;
        padding-left: 14px !important;
        color: #475569 !important;
        margin: 1.2rem 0 !important;
        font-style: italic !important;
    }

    /* Toolbar Hover Effects */
    .ql-snow.ql-toolbar button:hover,
    .ql-snow .ql-toolbar button:hover,
    .ql-snow.ql-toolbar button.ql-active,
    .ql-snow .ql-toolbar button.ql-active {
        color: #e50914 !important;
    }

    .ql-snow.ql-toolbar button:hover .ql-stroke,
    .ql-snow .ql-toolbar button:hover .ql-stroke,
    .ql-snow.ql-toolbar button.ql-active .ql-stroke,
    .ql-snow .ql-toolbar button.ql-active .ql-stroke {
        stroke: #e50914 !important;
    }

    .ql-snow.ql-toolbar button:hover .ql-fill,
    .ql-snow .ql-toolbar button:hover .ql-fill,
    .ql-snow.ql-toolbar button.ql-active .ql-fill,
    .ql-snow .ql-toolbar button.ql-active .ql-fill {
        fill: #e50914 !important;
    }

    .sticky-bottom-bar {
        background: #fff;
        border-top: 1px solid #e2e8f0;
        padding: 16px 25px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        border-bottom-left-radius: 12px;
        border-bottom-right-radius: 12px;
    }

    .save-btn {
        background-color: #e50914;
        border-color: #e50914;
        color: #fff;
        font-weight: 600;
        padding: 10px 24px;
        border-radius: 8px;
        box-shadow: 0 4px 12px rgba(229, 9, 20, 0.25);
        transition: all 0.2s ease;
    }

    .save-btn:hover {
        background-color: #c80812;
        border-color: #c80812;
        color: #fff;
        transform: translateY(-1px);
        box-shadow: 0 6px 16px rgba(229, 9, 20, 0.35);
    }

    .view-live-btn {
        background: #f8fafc;
        border: 1px solid #cbd5e1;
        color: #475569;
        font-weight: 600;
        padding: 10px 18px;
        border-radius: 8px;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        transition: all 0.2s ease;
    }

    .view-live-btn:hover {
        background: #e2e8f0;
        color: #0f172a;
        text-decoration: none;
    }
</style>

<div class="app-page-title">
    <div class="page-title-wrapper">
        <div class="page-title-heading">
            <div class="page-title-icon">
                <i class="pe-7s-note2 icon-gradient bg-warm-flame"></i>
            </div>
            <div>
                Cookie Policy & Legal Terms Management
                <div class="page-title-subheading">
                    Format and edit website policies with the rich text editor. Use formatting tools for bold, headings, bullet lists, new lines, and clean text layout.
                </div>
            </div>
        </div>
        <div class="page-title-actions">
            <a href="{{ url('/services#three') }}" target="_blank" class="view-live-btn mr-2">
                <i class="fa fa-external-link"></i> View Live Policies
            </a>
            <button type="submit" form="policyForm" class="btn save-btn">
                <i class="fa fa-check-circle mr-1"></i> Save All Policies
            </button>
        </div>
    </div>
</div>

{{-- Success and Error Alerts --}}
@if (session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="fa fa-check-circle mr-2"></i> <strong>Success:</strong> {{ session('success') }}
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>
@endif

@if (isset($errors) && $errors->any())
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <i class="fa fa-exclamation-triangle mr-2"></i> <strong>Please correct the following:</strong>
        <ul class="mb-0 mt-1 pl-3">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>
@endif

@php
    $privacy = $term->privacy ?? '';
    $equality = $term->equality ?? '';
    $cookie = $term->cookie ?? '';
    $terms = $term->terms ?? '';
@endphp

<div class="policy-card">
    {{-- Tabs Navigation --}}
    <ul class="nav policy-tabs-nav" id="policyTabs" role="tablist">
        <li class="nav-item">
            <a class="nav-link active" id="cookie-tab" data-toggle="tab" href="#tab-cookie" role="tab" aria-controls="tab-cookie" aria-selected="true">
                <i class="fa fa-globe mr-1"></i> Cookie Policy
                <span class="badge-counter" id="cookie-badge">Loading...</span>
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link" id="privacy-tab" data-toggle="tab" href="#tab-privacy" role="tab" aria-controls="tab-privacy" aria-selected="false">
                <i class="fa fa-shield mr-1"></i> Privacy Policy
                <span class="badge-counter" id="privacy-badge">Loading...</span>
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link" id="equality-tab" data-toggle="tab" href="#tab-equality" role="tab" aria-controls="tab-equality" aria-selected="false">
                <i class="fa fa-balance-scale mr-1"></i> Equality Guidelines
                <span class="badge-counter" id="equality-badge">Loading...</span>
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link" id="terms-tab" data-toggle="tab" href="#tab-terms" role="tab" aria-controls="tab-terms" aria-selected="false">
                <i class="fa fa-file-text mr-1"></i> Terms & Conditions
                <span class="badge-counter" id="terms-badge">Loading...</span>
            </a>
        </li>
    </ul>

    {{-- Main Form --}}
    <form action="{{ route('admin.cookie') }}" method="POST" id="policyForm">
        @csrf
        @method('PUT')

        {{-- Hidden Inputs Synced from Editors on Submit --}}
        <input type="hidden" name="cookie" id="cookie-hidden" value="{{ $cookie }}">
        <input type="hidden" name="privacy" id="privacy-hidden" value="{{ $privacy }}">
        <input type="hidden" name="equality" id="equality-hidden" v alue="{{ $equality }}">
        <input type="hidden" name="terms" id="terms-hidden" value="{{ $terms }}">

        <div class="tab-content" id="policyTabContent">
            {{-- Cookie Policy Tab (Active by Default) --}}
            <div class="tab-pane fade show active" id="tab-cookie" role="tabpanel" aria-labelledby="cookie-tab">
                <div class="tab-pane-container">
                    <div class="editor-section-header">
                        <div>
                            <h4><i class="fa fa-globe text-warning"></i> Cookie Policy</h4>
                            <p>Edit and format the cookie consent information and tracking disclosures presented to visitors.</p>
                        </div>
                        <div class="editor-stats">
                            <span>Words: <strong id="cookie-words">0</strong></span>
                            <span>Characters: <strong id="cookie-chars">0</strong></span>
                        </div>
                    </div>

                    <div class="quill-wrapper">
                        <div id="cookie-editor" class="editor-content">
                            {!! $cookie !!}
                        </div>
                    </div>
                </div>
            </div>

            {{-- Privacy Policy Tab --}}
            <div class="tab-pane fade" id="tab-privacy" role="tabpanel" aria-labelledby="privacy-tab">
                <div class="tab-pane-container">
                    <div class="editor-section-header">
                        <div>
                            <h4><i class="fa fa-shield text-info"></i> Privacy Policy</h4>
                            <p>Manage data collection, processing disclosures, and user rights information.</p>
                        </div>
                        <div class="editor-stats">
                            <span>Words: <strong id="privacy-words">0</strong></span>
                            <span>Characters: <strong id="privacy-chars">0</strong></span>
                        </div>
                    </div>

                    <div class="quill-wrapper">
                        <div id="privacy-editor" class="editor-content">
                            {!! $privacy !!}
                        </div>
                    </div>
                </div>
            </div>

            {{-- Equality Guidelines Tab --}}
            <div class="tab-pane fade" id="tab-equality" role="tabpanel" aria-labelledby="equality-tab">
                <div class="tab-pane-container">
                    <div class="editor-section-header">
                        <div>
                            <h4><i class="fa fa-balance-scale text-success"></i> Equality Guidelines</h4>
                            <p>State fair housing, equal opportunity, and anti-discrimination policies.</p>
                        </div>
                        <div class="editor-stats">
                            <span>Words: <strong id="equality-words">0</strong></span>
                            <span>Characters: <strong id="equality-chars">0</strong></span>
                        </div>
                    </div>

                    <div class="quill-wrapper">
                        <div id="equality-editor" class="editor-content">
                            {!! $equality !!}
                        </div>
                    </div>
                </div>
            </div>

            {{-- Terms of Use Tab --}}
            <div class="tab-pane fade" id="tab-terms" role="tabpanel" aria-labelledby="terms-tab">
                <div class="tab-pane-container">
                    <div class="editor-section-header">
                        <div>
                            <h4><i class="fa fa-file-text text-primary"></i> Terms and Conditions</h4>
                            <p>Define portal usage terms, user commitments, listings rules, and legal agreements.</p>
                        </div>
                        <div class="editor-stats">
                            <span>Words: <strong id="terms-words">0</strong></span>
                            <span>Characters: <strong id="terms-chars">0</strong></span>
                        </div>
                    </div>

                    <div class="quill-wrapper">
                        <div id="terms-editor" class="editor-content">
                            {!! $terms !!}
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Bottom Action Bar --}}
        <div class="sticky-bottom-bar">
            <div class="text-muted small">
                <i class="fa fa-lightbulb-o text-warning mr-1"></i>
                <strong>Tip:</strong> Press <kbd>Ctrl+S</kbd> to quick-save anytime. Highlight text to format with <strong>Bold</strong>, bullet lists, headings, and colors.
            </div>
            <div>
                <button type="submit" class="btn save-btn">
                    <i class="fa fa-check-circle mr-1"></i> Save All Policies
                </button>
            </div>
        </div>
    </form>
</div>

<!-- Quill JS Library (Local, Zero External Dependencies) -->
<script src="{{ asset('dashboard/assets/quill.min.js') }}"></script>

<script>
(function($) {
    'use strict';

    var editors = {};

    function updateStats(key, text) {
        var clean = (text || '').trim();
        var words = clean.length > 0 ? clean.split(/\s+/).length : 0;
        var chars = clean.length;

        $('#' + key + '-words').text(words);
        $('#' + key + '-chars').text(chars);
        $('#' + key + '-badge').text(words + ' words');
    }

    function initQuill(key) {
        if (editors[key]) {
            return editors[key];
        }

        var editorEl = document.getElementById(key + '-editor');
        if (!editorEl) {
            return null;
        }

        if (typeof Quill === 'undefined') {
            console.error('Quill library is not loaded');
            return null;
        }

        // Initialize Quill with dynamically generated vector SVG toolbar
        var q = new Quill(editorEl, {
            theme: 'snow',
            placeholder: 'Write ' + key + ' policy content here...',
            modules: {
                toolbar: [
                    [{ 'header': [1, 2, 3, false] }],
                    ['bold', 'italic', 'underline', 'strike'],
                    [{ 'color': [] }, { 'background': [] }],
                    [{ 'list': 'ordered'}, { 'list': 'bullet' }],
                    [{ 'align': [] }],
                    ['blockquote', 'link'],
                    ['clean']
                ]
            }
        });

        // Add native tooltips to buttons
        var $toolbar = $(editorEl).prev('.ql-toolbar');
        $toolbar.find('.ql-bold').attr('title', 'Bold (Ctrl+B)');
        $toolbar.find('.ql-italic').attr('title', 'Italic (Ctrl+I)');
        $toolbar.find('.ql-underline').attr('title', 'Underline (Ctrl+U)');
        $toolbar.find('.ql-strike').attr('title', 'Strikethrough');
        $toolbar.find('.ql-blockquote').attr('title', 'Quote Block');
        $toolbar.find('.ql-link').attr('title', 'Insert Link');
        $toolbar.find('.ql-clean').attr('title', 'Clear Formatting');
        $toolbar.find('.ql-list[value="ordered"]').attr('title', 'Numbered List');
        $toolbar.find('.ql-list[value="bullet"]').attr('title', 'Bulleted List');

        // Sync to hidden input on change
        q.on('text-change', function() {
            var html = q.root.innerHTML;
            document.getElementById(key + '-hidden').value = html;
            updateStats(key, q.getText());
        });

        updateStats(key, q.getText());
        editors[key] = q;
        return q;
    }

    $(document).ready(function() {
        // Initialize ALL 4 editors immediately so every tab is fully rendered and styled
        ['cookie', 'privacy', 'equality', 'terms'].forEach(function(key) {
            initQuill(key);
        });

        // Reliable Tab Click Handler: works with or without Bootstrap JS
        $('.policy-tabs-nav .nav-link').on('click', function(e) {
            e.preventDefault();
            var target = $(this).attr('href'); // e.g. #tab-privacy
            if (!target) return;

            // Switch tab links
            $('.policy-tabs-nav .nav-link').removeClass('active').attr('aria-selected', 'false');
            $(this).addClass('active').attr('aria-selected', 'true');

            // Switch tab panes
            $('.tab-content .tab-pane').removeClass('show active');
            $(target).addClass('show active');

            // Update URL hash smoothly
            if (history.replaceState) {
                history.replaceState(null, null, target);
            }
        });

        // If URL already has a hash (e.g. #tab-privacy), activate that tab immediately
        var initialHash = window.location.hash;
        if (initialHash && $(initialHash).length) {
            $('.policy-tabs-nav a[href="' + initialHash + '"]').trigger('click');
        }

        // On form submit, copy the latest HTML from all editors to hidden inputs
        $('#policyForm').on('submit', function() {
            ['cookie', 'privacy', 'equality', 'terms'].forEach(function(key) {
                if (editors[key]) {
                    document.getElementById(key + '-hidden').value = editors[key].root.innerHTML;
                }
            });
        });

        // Global shortcut: Ctrl+S / Cmd+S to submit
        $(document).on('keydown', function(e) {
            if ((e.ctrlKey || e.metaKey) && (e.key === 's' || e.keyCode === 83)) {
                e.preventDefault();
                $('#policyForm').submit();
            }
        });
    });

})(jQuery);
</script>

@endsection
