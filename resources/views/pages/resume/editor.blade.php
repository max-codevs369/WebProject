@extends('layouts.app')

@section('title', 'CV Editor - ' . $template->name)

@push('styles')
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">

<style>
    * { box-sizing: border-box; }
    
    :root {
        --editor-bg: #f8f9fa;
        --sidebar-bg: #ffffff;
        --preview-bg: #e9ecef;
        --primary: #4CAF50;
        --primary-hover: #45a049;
        --text-main: #1a1a1a;
        --text-secondary: #6b7280;
        --border: #e5e7eb;
        --border-hover: #d1d5db;
        --danger: #ef4444;
        --warning: #f59e0b;
        --success: #10b981;
        --card-shadow: 0 1px 3px rgba(0,0,0,0.05);
        --card-shadow-hover: 0 4px 12px rgba(0,0,0,0.1);
    }
    
    body {
        font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
        margin: 0;
        padding: 0;
        background: var(--editor-bg);
        overflow-x: hidden;
    }

    /* Editor Layout */
    .editor-wrapper {
        display: flex;
        height: 100vh;
        overflow: hidden;
    }

    /* Left Sidebar - Form Editor */
    .editor-sidebar {
        width: 420px;
        background: var(--sidebar-bg);
        border-right: 1px solid var(--border);
        display: flex;
        flex-direction: column;
        height: 100vh;
        position: relative;
        z-index: 100;
    }

    /* Sidebar Header */
    .sidebar-header {
        padding: 20px 24px;
        border-bottom: 1px solid var(--border);
        background: white;
        position: sticky;
        top: 0;
        z-index: 10;
    }

    .template-info-mini {
        display: flex;
        align-items: center;
        gap: 12px;
        margin-bottom: 16px;
    }

    .template-thumb-mini {
        width: 48px;
        height: 64px;
        border-radius: 4px;
        object-fit: cover;
        box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    }

    .template-meta h3 {
        font-size: 16px;
        font-weight: 700;
        color: var(--text-main);
        margin: 0 0 4px 0;
    }

    .template-meta p {
        font-size: 13px;
        color: var(--text-secondary);
        margin: 0;
    }

    .editor-tabs {
        display: flex;
        gap: 4px;
        background: var(--editor-bg);
        padding: 4px;
        border-radius: 8px;
    }

    .tab-btn {
        flex: 1;
        padding: 8px 16px;
        background: transparent;
        border: none;
        border-radius: 6px;
        font-size: 13px;
        font-weight: 600;
        color: var(--text-secondary);
        cursor: pointer;
        transition: all 0.2s;
    }

    .tab-btn.active {
        background: white;
        color: var(--primary);
        box-shadow: 0 1px 3px rgba(0,0,0,0.05);
    }

    .tab-btn:hover:not(.active) {
        color: var(--text-main);
    }

    /* Sidebar Content */
    .sidebar-content {
        flex: 1;
        overflow-y: auto;
        padding: 24px;
    }

    .sidebar-content::-webkit-scrollbar {
        width: 6px;
    }

    .sidebar-content::-webkit-scrollbar-track {
        background: transparent;
    }

    .sidebar-content::-webkit-scrollbar-thumb {
        background: var(--border-hover);
        border-radius: 10px;
    }

    /* Form Sections */
    .form-section {
        margin-bottom: 32px;
        display: none;
    }

    .form-section.active {
        display: block;
        animation: fadeInUp 0.3s ease;
    }

    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(10px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .section-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 20px;
        padding-bottom: 12px;
        border-bottom: 2px solid var(--border);
    }

    .section-header h4 {
        font-size: 15px;
        font-weight: 700;
        color: var(--text-main);
        margin: 0;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .section-header i {
        color: var(--primary);
        font-size: 16px;
    }

    .add-item-btn {
        padding: 6px 12px;
        background: var(--primary);
        color: white;
        border: none;
        border-radius: 6px;
        font-size: 12px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.2s;
    }

    .add-item-btn:hover {
        background: var(--primary-hover);
        transform: translateY(-1px);
    }

    /* Form Groups */
    .form-group {
        margin-bottom: 20px;
    }

    .form-group label {
        display: block;
        font-size: 13px;
        font-weight: 600;
        color: var(--text-main);
        margin-bottom: 8px;
    }

    .form-group label .required {
        color: var(--danger);
        margin-left: 2px;
    }

    .form-group input,
    .form-group textarea,
    .form-group select {
        width: 100%;
        padding: 10px 14px;
        border: 1.5px solid var(--border);
        border-radius: 8px;
        font-size: 14px;
        font-family: inherit;
        color: var(--text-main);
        transition: all 0.2s;
        background: white;
    }

    .form-group input:focus,
    .form-group textarea:focus,
    .form-group select:focus {
        outline: none;
        border-color: var(--primary);
        box-shadow: 0 0 0 3px rgba(76, 175, 80, 0.1);
    }

    .form-group textarea {
        min-height: 100px;
        resize: vertical;
        font-family: inherit;
    }

    .form-group .hint {
        font-size: 12px;
        color: var(--text-secondary);
        margin-top: 6px;
        display: flex;
        align-items: center;
        gap: 4px;
    }

    .form-group .hint i {
        font-size: 11px;
    }

    /* Two Column Layout */
    .form-row {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 16px;
    }

    /* Date Range */
    .date-range {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .date-range input {
        flex: 1;
    }

    .date-range span {
        color: var(--text-secondary);
        font-weight: 500;
    }

    /* Checkbox */
    .checkbox-group {
        display: flex;
        align-items: center;
        gap: 8px;
        margin-top: 12px;
    }

    .checkbox-group input[type="checkbox"] {
        width: 18px;
        height: 18px;
        cursor: pointer;
        accent-color: var(--primary);
    }

    .checkbox-group label {
        margin: 0;
        font-size: 14px;
        cursor: pointer;
    }

    /* Item Card (for experience, education, etc) */
    .item-card {
        background: var(--editor-bg);
        border: 1px solid var(--border);
        border-radius: 12px;
        padding: 20px;
        margin-bottom: 16px;
        position: relative;
        transition: all 0.2s;
    }

    .item-card:hover {
        border-color: var(--border-hover);
        box-shadow: var(--card-shadow-hover);
    }

    .item-card-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        margin-bottom: 16px;
    }

    .item-card-title {
        font-size: 14px;
        font-weight: 700;
        color: var(--text-main);
        margin: 0 0 4px 0;
    }

    .item-card-subtitle {
        font-size: 12px;
        color: var(--text-secondary);
        margin: 0;
    }

    .item-card-actions {
        display: flex;
        gap: 6px;
    }

    .icon-btn {
        width: 28px;
        height: 28px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: white;
        border: 1px solid var(--border);
        border-radius: 6px;
        cursor: pointer;
        transition: all 0.2s;
        color: var(--text-secondary);
        font-size: 12px;
    }

    .icon-btn:hover {
        background: var(--editor-bg);
        color: var(--text-main);
    }

    .icon-btn.delete:hover {
        background: #fee;
        border-color: var(--danger);
        color: var(--danger);
    }

    /* Skills Tags */
    .skills-input-wrapper {
        position: relative;
    }

    .skills-tags {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        padding: 10px;
        border: 1.5px solid var(--border);
        border-radius: 8px;
        min-height: 46px;
        background: white;
        cursor: text;
    }

    .skills-tags.focused {
        border-color: var(--primary);
        box-shadow: 0 0 0 3px rgba(76, 175, 80, 0.1);
    }

    .skill-tag {
        display: flex;
        align-items: center;
        gap: 6px;
        padding: 6px 10px;
        background: var(--primary);
        color: white;
        border-radius: 6px;
        font-size: 13px;
        font-weight: 500;
    }

    .skill-tag button {
        background: none;
        border: none;
        color: white;
        cursor: pointer;
        padding: 0;
        width: 16px;
        height: 16px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        transition: background 0.2s;
    }

    .skill-tag button:hover {
        background: rgba(255,255,255,0.2);
    }

    .skills-tags input {
        border: none;
        outline: none;
        padding: 6px 4px;
        flex: 1;
        min-width: 120px;
        font-size: 14px;
    }

    /* Photo Upload */
    .photo-upload {
        display: flex;
        align-items: center;
        gap: 16px;
    }

    .photo-preview {
        width: 80px;
        height: 80px;
        border-radius: 12px;
        background: var(--editor-bg);
        border: 2px dashed var(--border);
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
        position: relative;
    }

    .photo-preview img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .photo-preview i {
        font-size: 24px;
        color: var(--text-secondary);
    }

    .photo-actions {
        flex: 1;
    }

    .upload-btn {
        padding: 8px 16px;
        background: white;
        border: 1.5px solid var(--border);
        border-radius: 8px;
        font-size: 13px;
        font-weight: 600;
        color: var(--text-main);
        cursor: pointer;
        transition: all 0.2s;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }

    .upload-btn:hover {
        border-color: var(--primary);
        color: var(--primary);
    }

    .upload-btn input[type="file"] {
        display: none;
    }

    /* Right Side - Live Preview */
    .editor-preview {
        flex: 1;
        background: var(--preview-bg);
        display: flex;
        flex-direction: column;
        height: 100vh;
        position: relative;
    }

    /* Preview Toolbar */
    .preview-toolbar {
        background: white;
        border-bottom: 1px solid var(--border);
        padding: 16px 24px;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .preview-actions {
        display: flex;
        gap: 12px;
    }

    .toolbar-btn {
        padding: 10px 20px;
        border: 1.5px solid var(--border);
        background: white;
        border-radius: 8px;
        font-size: 14px;
        font-weight: 600;
        color: var(--text-main);
        cursor: pointer;
        transition: all 0.2s;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .toolbar-btn:hover {
        border-color: var(--border-hover);
        background: var(--editor-bg);
    }

    .toolbar-btn.primary {
        background: var(--primary);
        border-color: var(--primary);
        color: white;
    }

    .toolbar-btn.primary:hover {
        background: var(--primary-hover);
        border-color: var(--primary-hover);
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(76, 175, 80, 0.3);
    }

    .zoom-controls {
        display: flex;
        align-items: center;
        gap: 8px;
        background: var(--editor-bg);
        padding: 6px;
        border-radius: 8px;
    }

    .zoom-btn {
        width: 32px;
        height: 32px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: white;
        border: 1px solid var(--border);
        border-radius: 6px;
        cursor: pointer;
        transition: all 0.2s;
        font-size: 14px;
        color: var(--text-secondary);
    }

    .zoom-btn:hover {
        background: white;
        color: var(--text-main);
        border-color: var(--border-hover);
    }

    .zoom-level {
        font-size: 13px;
        font-weight: 600;
        color: var(--text-main);
        min-width: 45px;
        text-align: center;
        font-family: 'JetBrains Mono', monospace;
    }

    /* Preview Canvas */
    .preview-canvas {
        flex: 1;
        padding: 40px;
        overflow: auto;
        display: flex;
        justify-content: center;
        align-items: flex-start;
    }

    .preview-canvas::-webkit-scrollbar {
        width: 8px;
        height: 8px;
    }

    .preview-canvas::-webkit-scrollbar-track {
        background: transparent;
    }

    .preview-canvas::-webkit-scrollbar-thumb {
        background: var(--border-hover);
        border-radius: 10px;
    }

    .cv-preview-container {
        width: 210mm; /* A4 width */
        min-height: 297mm; /* A4 height */
        background: white;
        box-shadow: 
            0 0 0 1px rgba(0,0,0,0.05),
            0 20px 60px rgba(0,0,0,0.15);
        border-radius: 4px;
        transform-origin: top center;
        transition: transform 0.3s ease;
    }

    /* CV Template Styles */
    .cv-template {
        padding: 40px;
        font-family: 'Inter', sans-serif;
    }

    .cv-header {
        text-align: center;
        padding-bottom: 30px;
        border-bottom: 3px solid var(--primary);
        margin-bottom: 30px;
    }

    .cv-photo {
        width: 120px;
        height: 120px;
        border-radius: 50%;
        margin: 0 auto 20px;
        background: var(--editor-bg);
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
    }

    .cv-photo img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .cv-name {
        font-size: 32px;
        font-weight: 800;
        color: var(--text-main);
        margin: 0 0 8px 0;
    }

    .cv-title {
        font-size: 18px;
        color: var(--text-secondary);
        margin: 0 0 16px 0;
        font-weight: 500;
    }

    .cv-contact {
        display: flex;
        justify-content: center;
        gap: 20px;
        flex-wrap: wrap;
        font-size: 14px;
        color: var(--text-secondary);
    }

    .cv-contact-item {
        display: flex;
        align-items: center;
        gap: 6px;
    }

    .cv-section {
        margin-bottom: 30px;
    }

    .cv-section-title {
        font-size: 20px;
        font-weight: 700;
        color: var(--text-main);
        margin: 0 0 16px 0;
        padding-bottom: 8px;
        border-bottom: 2px solid var(--primary);
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .cv-section-title i {
        color: var(--primary);
        font-size: 18px;
    }

    .cv-item {
        margin-bottom: 20px;
    }

    .cv-item-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        margin-bottom: 8px;
    }

    .cv-item-title {
        font-size: 16px;
        font-weight: 700;
        color: var(--text-main);
        margin: 0;
    }

    .cv-item-subtitle {
        font-size: 14px;
        color: var(--text-secondary);
        margin: 4px 0 0 0;
    }

    .cv-item-date {
        font-size: 13px;
        color: var(--text-secondary);
        font-weight: 600;
        background: var(--editor-bg);
        padding: 4px 12px;
        border-radius: 6px;
    }

    .cv-item-desc {
        font-size: 14px;
        color: var(--text-main);
        line-height: 1.6;
        margin: 8px 0 0 0;
    }

    .cv-skills-list {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
    }

    .cv-skill {
        padding: 8px 16px;
        background: var(--primary);
        color: white;
        border-radius: 6px;
        font-size: 14px;
        font-weight: 600;
    }

    /* Responsive */
    @media (max-width: 1200px) {
        .editor-sidebar {
            width: 360px;
        }
    }

    @media (max-width: 992px) {
        .editor-wrapper {
            flex-direction: column;
        }
        
        .editor-sidebar {
            width: 100%;
            height: auto;
            max-height: 50vh;
        }
        
        .editor-preview {
            height: 50vh;
        }
    }

    /* Loading State */
    .loading-overlay {
        position: fixed;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: rgba(255,255,255,0.9);
        backdrop-filter: blur(4px);
        display: none;
        align-items: center;
        justify-content: center;
        z-index: 1000;
    }

    .loading-overlay.active {
        display: flex;
    }

    .spinner {
        width: 48px;
        height: 48px;
        border: 4px solid var(--border);
        border-top-color: var(--primary);
        border-radius: 50%;
        animation: spin 0.8s linear infinite;
    }

    @keyframes spin {
        to { transform: rotate(360deg); }
    }

    /* Success Toast */
    .toast {
        position: fixed;
        bottom: 24px;
        right: 24px;
        background: white;
        padding: 16px 24px;
        border-radius: 12px;
        box-shadow: 0 10px 40px rgba(0,0,0,0.15);
        display: flex;
        align-items: center;
        gap: 12px;
        transform: translateY(100px);
        opacity: 0;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        z-index: 1001;
    }

    .toast.show {
        transform: translateY(0);
        opacity: 1;
    }

    .toast.success {
        border-left: 4px solid var(--success);
    }

    .toast i {
        font-size: 20px;
        color: var(--success);
    }

    .toast-message {
        font-size: 14px;
        font-weight: 600;
        color: var(--text-main);
    }
</style>
@endpush

@section('content')

<div class="editor-wrapper">
    
    <!-- Left Sidebar - Form Editor -->
    <aside class="editor-sidebar">
        <div class="sidebar-header">
            <div class="template-info-mini">
                <img src="{{ Storage::url($template->thumbnail) }}" alt="{{ $template->name }}" class="template-thumb-mini">
                <div class="template-meta">
                    <h3>{{ $template->name }}</h3>
                    <p>Edit CV Anda</p>
                </div>
            </div>
            
            <div class="editor-tabs">
                <button class="tab-btn active" data-tab="personal">Personal</button>
                <button class="tab-btn" data-tab="experience">Pengalaman</button>
                <button class="tab-btn" data-tab="education">Pendidikan</button>
                <button class="tab-btn" data-tab="skills">Skills</button>
            </div>
        </div>

        <div class="sidebar-content">
            <!-- Personal Info Section -->
            <div class="form-section active" id="personal-section">
                <div class="section-header">
                    <h4><i class="fas fa-user"></i> Informasi Personal</h4>
                </div>

                <div class="form-group">
                    <label>Foto Profil</label>
                    <div class="photo-upload">
                        <div class="photo-preview" id="photoPreview">
                            <i class="fas fa-user"></i>
                        </div>
                        <div class="photo-actions">
                            <label class="upload-btn">
                                <i class="fas fa-upload"></i> Upload Foto
                                <input type="file" id="photoInput" accept="image/*">
                            </label>
                            <p class="hint"><i class="fas fa-info-circle"></i> Max 2MB, JPG/PNG</p>
                        </div>
                    </div>
                </div>

                <div class="form-group">
                    <label>Nama Lengkap <span class="required">*</span></label>
                    <input type="text" id="fullName" placeholder="Masukkan nama lengkap" value="{{ $template->sample_data['name'] ?? 'Muhammad Patel' }}">
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label>Tempat Lahir</label>
                        <input type="text" id="birthPlace" placeholder="Kota kelahiran" value="{{ $template->sample_data['birth_place'] ?? 'Anywhere' }}">
                    </div>
                    <div class="form-group">
                        <label>Tanggal Lahir</label>
                        <input type="date" id="birthDate" value="{{ $template->sample_data['birth_date'] ?? '1998-05-16' }}">
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label>Jenis Kelamin</label>
                        <select id="gender">
                            <option value="Laki-laki" {{ ($template->sample_data['gender'] ?? 'Laki-laki') == 'Laki-laki' ? 'selected' : '' }}>Laki-laki</option>
                            <option value="Perempuan" {{ ($template->sample_data['gender'] ?? '') == 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Agama</label>
                        <select id="religion">
                            <option value="Islam" {{ ($template->sample_data['religion'] ?? 'Islam') == 'Islam' ? 'selected' : '' }}>Islam</option>
                            <option value="Kristen">Kristen</option>
                            <option value="Katolik">Katolik</option>
                            <option value="Hindu">Hindu</option>
                            <option value="Buddha">Buddha</option>
                            <option value="Konghucu">Konghucu</option>
                        </select>
                    </div>
                </div>

                <div class="form-group">
                    <label>Alamat</label>
                    <input type="text" id="address" placeholder="Alamat lengkap" value="{{ $template->sample_data['address'] ?? 'Anywhere 123 St., Any City' }}">
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label>Nomor Telepon</label>
                        <input type="tel" id="phone" placeholder="+62 812 3456 7890" value="{{ $template->sample_data['phone'] ?? '123-456-7890' }}">
                    </div>
                    <div class="form-group">
                        <label>Email</label>
                        <input type="email" id="email" placeholder="email@example.com" value="{{ $template->sample_data['email'] ?? 'hello@reallygreatwbsite.com' }}">
                    </div>
                </div>
            </div>

            <!-- Experience Section -->
            <div class="form-section" id="experience-section">
                <div class="section-header">
                    <h4><i class="fas fa-briefcase"></i> Pengalaman Organisasi & Kerja</h4>
                    <button class="add-item-btn" onclick="addExperience()">
                        <i class="fas fa-plus"></i> Tambah
                    </button>
                </div>

                <div id="experienceList">
                    <!-- Pengalaman Organisasi -->
                    <div class="item-card">
                        <div class="item-card-header">
                            <div>
                                <h5 class="item-card-title">Ketua Himpunan Mahasiswa</h5>
                                <p class="item-card-subtitle">Universitas Negeri Rimbeno</p>
                            </div>
                            <div class="item-card-actions">
                                <button class="icon-btn"><i class="fas fa-grip-vertical"></i></button>
                                <button class="icon-btn delete" onclick="this.closest('.item-card').remove()"><i class="fas fa-trash"></i></button>
                            </div>
                        </div>

                        <div class="form-group">
                            <label>Posisi</label>
                            <input type="text" value="Ketua Himpunan Mahasiswa">
                        </div>

                        <div class="form-group">
                            <label>Organisasi/Perusahaan</label>
                            <input type="text" value="Universitas Negeri Rimbeno">
                        </div>

                        <div class="form-group">
                            <label>Periode</label>
                            <div class="date-range">
                                <input type="text" value="2017" placeholder="Tahun Mulai">
                                <span>—</span>
                                <input type="text" value="2021" placeholder="Tahun Selesai">
                            </div>
                        </div>
                    </div>

                    <div class="item-card">
                        <div class="item-card-header">
                            <div>
                                <h5 class="item-card-title">Ketua Osis</h5>
                                <p class="item-card-subtitle">SMA Negeri Liceria</p>
                            </div>
                            <div class="item-card-actions">
                                <button class="icon-btn"><i class="fas fa-grip-vertical"></i></button>
                                <button class="icon-btn delete" onclick="this.closest('.item-card').remove()"><i class="fas fa-trash"></i></button>
                            </div>
                        </div>

                        <div class="form-group">
                            <label>Posisi</label>
                            <input type="text" value="Ketua Osis">
                        </div>

                        <div class="form-group">
                            <label>Organisasi/Perusahaan</label>
                            <input type="text" value="SMA Negeri Liceria">
                        </div>

                        <div class="form-group">
                            <label>Periode</label>
                            <div class="date-range">
                                <input type="text" value="2014" placeholder="Tahun Mulai">
                                <span>—</span>
                                <input type="text" value="2017" placeholder="Tahun Selesai">
                            </div>
                        </div>
                    </div>

                    <!-- Pengalaman Kerja -->
                    <div class="item-card" style="border-left: 4px solid var(--primary);">
                        <div class="item-card-header">
                            <div>
                                <h5 class="item-card-title">Karyawan Magang</h5>
                                <p class="item-card-subtitle">Perusahaan Liceria</p>
                            </div>
                            <div class="item-card-actions">
                                <button class="icon-btn"><i class="fas fa-grip-vertical"></i></button>
                                <button class="icon-btn delete" onclick="this.closest('.item-card').remove()"><i class="fas fa-trash"></i></button>
                            </div>
                        </div>

                        <div class="form-group">
                            <label>Posisi</label>
                            <input type="text" value="Karyawan Magang">
                        </div>

                        <div class="form-group">
                            <label>Organisasi/Perusahaan</label>
                            <input type="text" value="Perusahaan Liceria">
                        </div>

                        <div class="form-group">
                            <label>Periode</label>
                            <div class="date-range">
                                <input type="text" value="2021" placeholder="Tahun Mulai">
                                <span>—</span>
                                <input type="text" value="2022" placeholder="Tahun Selesai">
                            </div>
                        </div>
                    </div>

                    <div class="item-card" style="border-left: 4px solid var(--primary);">
                        <div class="item-card-header">
                            <div>
                                <h5 class="item-card-title">Pekerja Lepas</h5>
                                <p class="item-card-subtitle">Wardiere Inc.</p>
                            </div>
                            <div class="item-card-actions">
                                <button class="icon-btn"><i class="fas fa-grip-vertical"></i></button>
                                <button class="icon-btn delete" onclick="this.closest('.item-card').remove()"><i class="fas fa-trash"></i></button>
                            </div>
                        </div>

                        <div class="form-group">
                            <label>Posisi</label>
                            <input type="text" value="Pekerja Lepas">
                        </div>

                        <div class="form-group">
                            <label>Organisasi/Perusahaan</label>
                            <input type="text" value="Wardiere Inc.">
                        </div>

                        <div class="form-group">
                            <label>Periode</label>
                            <div class="date-range">
                                <input type="text" value="2020" placeholder="Tahun Mulai">
                                <span>—</span>
                                <input type="text" value="2021" placeholder="Tahun Selesai">
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Education Section -->
            <div class="form-section" id="education-section">
                <div class="section-header">
                    <h4><i class="fas fa-graduation-cap"></i> Riwayat Pendidikan</h4>
                    <button class="add-item-btn" onclick="addEducation()">
                        <i class="fas fa-plus"></i> Tambah
                    </button>
                </div>

                <div id="educationList">
                    <div class="item-card">
                        <div class="item-card-header">
                            <div>
                                <h5 class="item-card-title">Universitas Negeri Rimbeno</h5>
                                <p class="item-card-subtitle">2017-2021</p>
                            </div>
                            <div class="item-card-actions">
                                <button class="icon-btn"><i class="fas fa-grip-vertical"></i></button>
                                <button class="icon-btn delete" onclick="this.closest('.item-card').remove()"><i class="fas fa-trash"></i></button>
                            </div>
                        </div>

                        <div class="form-group">
                            <label>Institusi</label>
                            <input type="text" value="Universitas Negeri Rimbeno">
                        </div>

                        <div class="form-group">
                            <label>Tahun</label>
                            <div class="date-range">
                                <input type="number" value="2017" min="1950" max="2030" placeholder="Mulai">
                                <span>—</span>
                                <input type="number" value="2021" min="1950" max="2030" placeholder="Selesai">
                            </div>
                        </div>
                    </div>

                    <div class="item-card">
                        <div class="item-card-header">
                            <div>
                                <h5 class="item-card-title">SMA Negeri Liceria</h5>
                                <p class="item-card-subtitle">2014-2017</p>
                            </div>
                            <div class="item-card-actions">
                                <button class="icon-btn"><i class="fas fa-grip-vertical"></i></button>
                                <button class="icon-btn delete" onclick="this.closest('.item-card').remove()"><i class="fas fa-trash"></i></button>
                            </div>
                        </div>

                        <div class="form-group">
                            <label>Institusi</label>
                            <input type="text" value="SMA Negeri Liceria">
                        </div>

                        <div class="form-group">
                            <label>Tahun</label>
                            <div class="date-range">
                                <input type="number" value="2014" min="1950" max="2030" placeholder="Mulai">
                                <span>—</span>
                                <input type="number" value="2017" min="1950" max="2030" placeholder="Selesai">
                            </div>
                        </div>
                    </div>

                    <div class="item-card">
                        <div class="item-card-header">
                            <div>
                                <h5 class="item-card-title">SMP Negeri Fauget</h5>
                                <p class="item-card-subtitle">2011-2014</p>
                            </div>
                            <div class="item-card-actions">
                                <button class="icon-btn"><i class="fas fa-grip-vertical"></i></button>
                                <button class="icon-btn delete" onclick="this.closest('.item-card').remove()"><i class="fas fa-trash"></i></button>
                            </div>
                        </div>

                        <div class="form-group">
                            <label>Institusi</label>
                            <input type="text" value="SMP Negeri Fauget">
                        </div>

                        <div class="form-group">
                            <label>Tahun</label>
                            <div class="date-range">
                                <input type="number" value="2011" min="1950" max="2030" placeholder="Mulai">
                                <span>—</span>
                                <input type="number" value="2014" min="1950" max="2030" placeholder="Selesai">
                            </div>
                        </div>
                    </div>

                    <div class="item-card">
                        <div class="item-card-header">
                            <div>
                                <h5 class="item-card-title">SD Negeri Borcelle</h5>
                                <p class="item-card-subtitle">2005-2011</p>
                            </div>
                            <div class="item-card-actions">
                                <button class="icon-btn"><i class="fas fa-grip-vertical"></i></button>
                                <button class="icon-btn delete" onclick="this.closest('.item-card').remove()"><i class="fas fa-trash"></i></button>
                            </div>
                        </div>

                        <div class="form-group">
                            <label>Institusi</label>
                            <input type="text" value="SD Negeri Borcelle">
                        </div>

                        <div class="form-group">
                            <label>Tahun</label>
                            <div class="date-range">
                                <input type="number" value="2005" min="1950" max="2030" placeholder="Mulai">
                                <span>—</span>
                                <input type="number" value="2011" min="1950" max="2030" placeholder="Selesai">
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Skills Section -->
            <div class="form-section" id="skills-section">
                <div class="section-header">
                    <h4><i class="fas fa-star"></i> Kemampuan</h4>
                </div>

                <div class="form-group">
                    <label>Kemampuan/Skills</label>
                    <div class="skills-input-wrapper">
                        <div class="skills-tags" id="technicalSkills">
                            <div class="skill-tag">
                                Mampu mengoperasikan perangkat lunak
                                <button onclick="removeSkill(this)"><i class="fas fa-times"></i></button>
                            </div>
                            <div class="skill-tag">
                                Mampu berkomunikasi dengan baik
                                <button onclick="removeSkill(this)"><i class="fas fa-times"></i></button>
                            </div>
                            <div class="skill-tag">
                                Mampu bekerja sama dengan tim
                                <button onclick="removeSkill(this)"><i class="fas fa-times"></i></button>
                            </div>
                            <input type="text" placeholder="Ketik dan Enter untuk menambah...">
                        </div>
                    </div>
                    <p class="hint"><i class="fas fa-lightbulb"></i> Tekan Enter untuk menambah kemampuan</p>
                </div>

                <div class="form-group">
                    <label>Bahasa</label>
                    <div class="skills-input-wrapper">
                        <div class="skills-tags" id="languages">
                            <div class="skill-tag">
                                Indonesia
                                <button onclick="removeSkill(this)"><i class="fas fa-times"></i></button>
                            </div>
                            <div class="skill-tag">
                                Inggris Pasif
                                <button onclick="removeSkill(this)"><i class="fas fa-times"></i></button>
                            </div>
                            <input type="text" placeholder="Ketik dan Enter untuk menambah...">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </aside>

    <!-- Right Side - Live Preview -->
    <main class="editor-preview">
        <div class="preview-toolbar">
            <div class="preview-actions">
                <button class="toolbar-btn" onclick="exportPDF()">
                    <i class="fas fa-file-pdf"></i> Export PDF
                </button>
                <button class="toolbar-btn" onclick="saveProgress()">
                    <i class="fas fa-save"></i> Simpan
                </button>
                <button class="toolbar-btn primary" onclick="finishCV()">
                    <i class="fas fa-check"></i> Selesai
                </button>
            </div>

            <div class="zoom-controls">
                <button class="zoom-btn" onclick="zoomOut()">
                    <i class="fas fa-minus"></i>
                </button>
                <span class="zoom-level" id="zoomLevel">100%</span>
                <button class="zoom-btn" onclick="zoomIn()">
                    <i class="fas fa-plus"></i>
                </button>
            </div>
        </div>

        <div class="preview-canvas">
            <div class="cv-preview-container" id="cvPreview">
                <!-- CV Template Preview - Matching uploaded design -->
                <div class="cv-template" style="padding: 0; font-family: 'Inter', sans-serif;">
                    
                    <!-- Header with Photo -->
                    <div style="position: relative; padding: 40px 40px 30px 40px;">
                        <h1 style="font-size: 42px; font-weight: 800; color: #2d2d2d; margin: 0 0 40px 0; letter-spacing: -1px;">RIWAYAT HIDUP</h1>
                        
                        <!-- Photo positioned absolutely -->
                        <div style="position: absolute; top: 50px; right: 40px; width: 140px; height: 180px; border-radius: 8px; overflow: hidden; box-shadow: 0 4px 12px rgba(0,0,0,0.15); background: linear-gradient(135deg, #8B0000, #DC143C);">
                            <div id="previewPhoto">
                                <!-- Photo will be inserted here -->
                            </div>
                        </div>
                    </div>

                    <!-- Data Pribadi Section -->
                    <div style="padding: 0 40px 30px 40px;">
                        <div style="display: flex; align-items: center; gap: 12px; margin-bottom: 20px;">
                            <div style="width: 32px; height: 32px; background: #2d2d2d; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                                <i class="fas fa-user" style="color: white; font-size: 14px;"></i>
                            </div>
                            <h2 style="font-size: 20px; font-weight: 700; color: #2d2d2d; margin: 0; letter-spacing: 1px;">DATA PRIBADI</h2>
                        </div>

                        <table style="width: 100%; max-width: 500px; font-size: 14px; line-height: 2;">
                            <tr>
                                <td style="color: #2d2d2d; font-weight: 600; width: 180px;">Nama</td>
                                <td style="color: #555; padding-left: 20px;">: <span id="previewName">Muhammad Patel</span></td>
                            </tr>
                            <tr>
                                <td style="color: #2d2d2d; font-weight: 600;">Tempat, Tanggal Lahir</td>
                                <td style="color: #555; padding-left: 20px;">: <span id="previewBirthPlace">Anywhere</span>, <span id="previewBirthDate">16 Mei 1998</span></td>
                            </tr>
                            <tr>
                                <td style="color: #2d2d2d; font-weight: 600;">Jenis Kelamin</td>
                                <td style="color: #555; padding-left: 20px;">: <span id="previewGender">Laki-laki</span></td>
                            </tr>
                            <tr>
                                <td style="color: #2d2d2d; font-weight: 600;">Agama</td>
                                <td style="color: #555; padding-left: 20px;">: <span id="previewReligion">Islam</span></td>
                            </tr>
                            <tr>
                                <td style="color: #2d2d2d; font-weight: 600;">Alamat</td>
                                <td style="color: #555; padding-left: 20px;">: <span id="previewAddress">Anywhere 123 St., Any City</span></td>
                            </tr>
                            <tr>
                                <td style="color: #2d2d2d; font-weight: 600;">Nomor Telepon</td>
                                <td style="color: #555; padding-left: 20px;">: <span id="previewPhone">123-456-7890</span></td>
                            </tr>
                            <tr>
                                <td style="color: #2d2d2d; font-weight: 600;">Email</td>
                                <td style="color: #555; padding-left: 20px;">: <span id="previewEmail">hello@reallygreatwbsite.com</span></td>
                            </tr>
                        </table>
                    </div>

                    <!-- Riwayat Pendidikan Section -->
                    <div style="padding: 0 40px 30px 40px;">
                        <div style="display: flex; align-items: center; gap: 12px; margin-bottom: 20px;">
                            <div style="width: 32px; height: 32px; background: #2d2d2d; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                                <i class="fas fa-graduation-cap" style="color: white; font-size: 14px;"></i>
                            </div>
                            <h2 style="font-size: 20px; font-weight: 700; color: #2d2d2d; margin: 0; letter-spacing: 1px;">RIWAYAT PENDIDIKAN</h2>
                        </div>

                        <table style="width: 100%; font-size: 14px; line-height: 2;" id="previewEducation">
                            <tr>
                                <td style="color: #2d2d2d; font-weight: 600; width: 280px;">Universitas Negeri Rimbeno</td>
                                <td style="color: #555; text-align: right;">2017-2021</td>
                            </tr>
                            <tr>
                                <td style="color: #2d2d2d; font-weight: 600;">SMA Negeri Liceria</td>
                                <td style="color: #555; text-align: right;">2014-2017</td>
                            </tr>
                            <tr>
                                <td style="color: #2d2d2d; font-weight: 600;">SMP Negeri Fauget</td>
                                <td style="color: #555; text-align: right;">2011-2014</td>
                            </tr>
                            <tr>
                                <td style="color: #2d2d2d; font-weight: 600;">SD Negeri Borcelle</td>
                                <td style="color: #555; text-align: right;">2005-2011</td>
                            </tr>
                        </table>
                    </div>

                    <!-- Pengalaman Organisasi Section -->
                    <div style="padding: 0 40px 30px 40px;">
                        <div style="display: flex; align-items: center; gap: 12px; margin-bottom: 20px;">
                            <div style="width: 32px; height: 32px; background: #2d2d2d; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                                <i class="fas fa-users" style="color: white; font-size: 14px;"></i>
                            </div>
                            <h2 style="font-size: 20px; font-weight: 700; color: #2d2d2d; margin: 0; letter-spacing: 1px;">PENGALAMAN ORGANISASI</h2>
                        </div>

                        <table style="width: 100%; font-size: 14px; line-height: 2;" id="previewOrganization">
                            <tr>
                                <td style="color: #2d2d2d; font-weight: 600; width: 200px;">Ketua Himpunan Mahasiswa</td>
                                <td style="color: #555; width: 240px;">Universitas Negeri Rimbeno</td>
                                <td style="color: #555; text-align: right;">2017-2021</td>
                            </tr>
                            <tr>
                                <td style="color: #2d2d2d; font-weight: 600;">Ketua Osis</td>
                                <td style="color: #555;">SMA Negeri Liceria</td>
                                <td style="color: #555; text-align: right;">2014-2017</td>
                            </tr>
                        </table>
                    </div>

                    <!-- Pengalaman Kerja Section -->
                    <div style="padding: 0 40px 30px 40px;">
                        <div style="display: flex; align-items: center; gap: 12px; margin-bottom: 20px;">
                            <div style="width: 32px; height: 32px; background: #2d2d2d; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                                <i class="fas fa-briefcase" style="color: white; font-size: 14px;"></i>
                            </div>
                            <h2 style="font-size: 20px; font-weight: 700; color: #2d2d2d; margin: 0; letter-spacing: 1px;">PENGALAMAN KERJA</h2>
                        </div>

                        <table style="width: 100%; font-size: 14px; line-height: 2;" id="previewWork">
                            <tr>
                                <td style="color: #2d2d2d; font-weight: 600; width: 200px;">Karyawan Magang</td>
                                <td style="color: #555; width: 240px;">Perusahaan Liceria</td>
                                <td style="color: #555; text-align: right;">2021-2022</td>
                            </tr>
                            <tr>
                                <td style="color: #2d2d2d; font-weight: 600;">Pekerja Lepas</td>
                                <td style="color: #555;">Wardiere Inc.</td>
                                <td style="color: #555; text-align: right;">2020-2021</td>
                            </tr>
                        </table>
                    </div>

                    <!-- Kemampuan Section -->
                    <div style="padding: 0 40px 40px 40px;">
                        <div style="display: flex; align-items: center; gap: 12px; margin-bottom: 20px;">
                            <div style="width: 32px; height: 32px; background: #2d2d2d; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                                <i class="fas fa-star" style="color: white; font-size: 14px;"></i>
                            </div>
                            <h2 style="font-size: 20px; font-weight: 700; color: #2d2d2d; margin: 0; letter-spacing: 1px;">KEMAMPUAN</h2>
                        </div>

                        <div style="font-size: 14px; line-height: 2; color: #555;" id="previewSkills">
                            <div style="margin-bottom: 8px;">Mampu mengoperasikan perangkat lunak</div>
                            <div style="margin-bottom: 8px;">Mampu berkomunikasi dengan baik</div>
                            <div style="margin-bottom: 8px;">Mampu bekerja sama dengan tim</div>
                            <div style="margin-top: 16px; font-weight: 600; color: #2d2d2d;">Bahasa: <span style="font-weight: 400; color: #555;" id="previewLanguages">Indonesia, Inggris Pasif</span></div>
                        </div>
                    </div>

                    <!-- Decorative dots (bottom left) -->
                    <div style="position: absolute; bottom: 20px; left: 20px; width: 60px; height: 60px; opacity: 0.1;">
                        <svg width="60" height="60" xmlns="http://www.w3.org/2000/svg">
                            <defs>
                                <pattern id="dots" x="0" y="0" width="10" height="10" patternUnits="userSpaceOnUse">
                                    <circle cx="2" cy="2" r="2" fill="#2d2d2d"/>
                                </pattern>
                            </defs>
                            <rect width="60" height="60" fill="url(#dots)"/>
                        </svg>
                    </div>

                </div>
            </div>
        </div>
    </main>
</div>

<!-- Loading Overlay -->
<div class="loading-overlay" id="loadingOverlay">
    <div class="spinner"></div>
</div>

<!-- Toast Notification -->
<div class="toast success" id="toast">
    <i class="fas fa-check-circle"></i>
    <span class="toast-message" id="toastMessage">Perubahan tersimpan!</span>
</div>

@push('scripts')
<script>
// Tab Switching
document.querySelectorAll('.tab-btn').forEach(btn => {
    btn.addEventListener('click', function() {
        // Remove active class from all tabs and sections
        document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
        document.querySelectorAll('.form-section').forEach(s => s.classList.remove('active'));
        
        // Add active class to clicked tab
        this.classList.add('active');
        
        // Show corresponding section
        const tabName = this.dataset.tab;
        document.getElementById(tabName + '-section').classList.add('active');
    });
});

// Photo Upload
document.getElementById('photoInput').addEventListener('change', function(e) {
    const file = e.target.files[0];
    if (file) {
        const reader = new FileReader();
        reader.onload = function(e) {
            const preview = document.getElementById('photoPreview');
            preview.innerHTML = `<img src="${e.target.result}" alt="Photo">`;
            
            const previewPhoto = document.getElementById('previewPhoto');
            previewPhoto.innerHTML = `<img src="${e.target.result}" alt="Photo">`;
        };
        reader.readAsDataURL(file);
    }
});

// Live Preview Updates
document.getElementById('fullName').addEventListener('input', function(e) {
    document.getElementById('previewName').textContent = e.target.value || 'Nama Anda';
});

document.getElementById('birthPlace').addEventListener('input', function(e) {
    document.getElementById('previewBirthPlace').textContent = e.target.value || 'Tempat Lahir';
    updateBirthInfo();
});

document.getElementById('birthDate').addEventListener('input', function(e) {
    if (e.target.value) {
        const date = new Date(e.target.value);
        const months = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
        const formatted = `${date.getDate()} ${months[date.getMonth()]} ${date.getFullYear()}`;
        document.getElementById('previewBirthDate').textContent = formatted;
    }
    updateBirthInfo();
});

function updateBirthInfo() {
    const place = document.getElementById('birthPlace').value || 'Tempat Lahir';
    const date = document.getElementById('previewBirthDate').textContent;
    // This is already handled by individual updates
}

document.getElementById('gender').addEventListener('change', function(e) {
    document.getElementById('previewGender').textContent = e.target.value;
});

document.getElementById('religion').addEventListener('change', function(e) {
    document.getElementById('previewReligion').textContent = e.target.value;
});

document.getElementById('address').addEventListener('input', function(e) {
    document.getElementById('previewAddress').textContent = e.target.value || 'Alamat';
});

document.getElementById('phone').addEventListener('input', function(e) {
    document.getElementById('previewPhone').textContent = e.target.value || 'Nomor Telepon';
});

document.getElementById('email').addEventListener('input', function(e) {
    document.getElementById('previewEmail').textContent = e.target.value || 'email@example.com';
});

// Skills Tags Management
document.querySelectorAll('.skills-tags input').forEach(input => {
    input.addEventListener('keydown', function(e) {
        if (e.key === 'Enter' && this.value.trim()) {
            e.preventDefault();
            const skillTag = document.createElement('div');
            skillTag.className = 'skill-tag';
            skillTag.innerHTML = `
                ${this.value.trim()}
                <button onclick="removeSkill(this)"><i class="fas fa-times"></i></button>
            `;
            this.parentElement.insertBefore(skillTag, this);
            this.value = '';
        }
    });
    
    input.parentElement.addEventListener('click', function() {
        this.classList.add('focused');
    });
    
    input.addEventListener('blur', function() {
        setTimeout(() => {
            this.parentElement.classList.remove('focused');
        }, 200);
    });
});

function removeSkill(btn) {
    btn.parentElement.remove();
}

// Zoom Controls
let currentZoom = 100;

function zoomIn() {
    if (currentZoom < 150) {
        currentZoom += 10;
        updateZoom();
    }
}

function zoomOut() {
    if (currentZoom > 50) {
        currentZoom -= 10;
        updateZoom();
    }
}

function updateZoom() {
    const preview = document.getElementById('cvPreview');
    preview.style.transform = `scale(${currentZoom / 100})`;
    document.getElementById('zoomLevel').textContent = currentZoom + '%';
}

// Save Progress
function saveProgress() {
    showLoading();
    setTimeout(() => {
        hideLoading();
        showToast('Perubahan tersimpan!');
    }, 1000);
}

// Export PDF
function exportPDF() {
    showLoading();
    setTimeout(() => {
        hideLoading();
        showToast('PDF berhasil diexport!');
        // Add actual PDF export logic here
    }, 1500);
}

// Finish CV
function finishCV() {
    if (confirm('Apakah Anda yakin sudah selesai mengedit CV?')) {
        showLoading();
        setTimeout(() => {
            hideLoading();
            showToast('CV berhasil diselesaikan!');
            // Redirect to download page or success page
        }, 1500);
    }
}

// Add Experience
function addExperience() {
    const experienceList = document.getElementById('experienceList');
    const newItem = document.createElement('div');
    newItem.className = 'item-card';
    newItem.innerHTML = `
        <div class="item-card-header">
            <div>
                <h5 class="item-card-title">Posisi Baru</h5>
                <p class="item-card-subtitle">Nama Perusahaan</p>
            </div>
            <div class="item-card-actions">
                <button class="icon-btn"><i class="fas fa-grip-vertical"></i></button>
                <button class="icon-btn delete" onclick="this.closest('.item-card').remove()">
                    <i class="fas fa-trash"></i>
                </button>
            </div>
        </div>
        <div class="form-group">
            <label>Posisi</label>
            <input type="text" placeholder="e.g. Senior Developer">
        </div>
        <div class="form-group">
            <label>Perusahaan</label>
            <input type="text" placeholder="e.g. Google Inc.">
        </div>
        <div class="form-group">
            <label>Periode</label>
            <div class="date-range">
                <input type="month">
                <span>—</span>
                <input type="month">
            </div>
            <div class="checkbox-group">
                <input type="checkbox" id="currentJob${Date.now()}">
                <label for="currentJob${Date.now()}">Saat ini bekerja di sini</label>
            </div>
        </div>
        <div class="form-group">
            <label>Deskripsi</label>
            <textarea placeholder="Deskripsikan tanggung jawab dan pencapaian Anda..."></textarea>
        </div>
    `;
    experienceList.appendChild(newItem);
    showToast('Pengalaman baru ditambahkan!');
}

// Add Education
function addEducation() {
    const educationList = document.getElementById('educationList');
    const newItem = document.createElement('div');
    newItem.className = 'item-card';
    newItem.innerHTML = `
        <div class="item-card-header">
            <div>
                <h5 class="item-card-title">Gelar Baru</h5>
                <p class="item-card-subtitle">Nama Institusi</p>
            </div>
            <div class="item-card-actions">
                <button class="icon-btn"><i class="fas fa-grip-vertical"></i></button>
                <button class="icon-btn delete" onclick="this.closest('.item-card').remove()">
                    <i class="fas fa-trash"></i>
                </button>
            </div>
        </div>
        <div class="form-group">
            <label>Gelar</label>
            <input type="text" placeholder="e.g. Bachelor of Computer Science">
        </div>
        <div class="form-group">
            <label>Institusi</label>
            <input type="text" placeholder="e.g. MIT">
        </div>
        <div class="form-group">
            <label>Tahun</label>
            <div class="date-range">
                <input type="number" min="1950" max="2030" placeholder="Mulai">
                <span>—</span>
                <input type="number" min="1950" max="2030" placeholder="Selesai">
            </div>
        </div>
        <div class="form-group">
            <label>GPA (Opsional)</label>
            <input type="text" placeholder="e.g. 3.85 / 4.00">
        </div>
    `;
    educationList.appendChild(newItem);
    showToast('Pendidikan baru ditambahkan!');
}

// Utility Functions
function showLoading() {
    document.getElementById('loadingOverlay').classList.add('active');
}

function hideLoading() {
    document.getElementById('loadingOverlay').classList.remove('active');
}

function showToast(message) {
    const toast = document.getElementById('toast');
    const toastMessage = document.getElementById('toastMessage');
    toastMessage.textContent = message;
    toast.classList.add('show');
    setTimeout(() => {
        toast.classList.remove('show');
    }, 3000);
}

// Auto-save every 30 seconds
setInterval(() => {
    saveProgress();
}, 30000);
</script>
@endpush

@endsection