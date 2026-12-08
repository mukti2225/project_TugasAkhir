@extends('layouts.app', [
    'title' => 'Pendaftaran Peserta Didik Baru',
])

@section('content')
    <div class="spmb">
        <div class="container py-3">
            <div class="row g-4">

                <!-- Sidebar -->
                @include('components.sidebar-spmb', [
                    'infoText' => 'Pastikan data yang diisi benar dan sesuai dokumen resmi.',
                ])

                <!-- Content -->
                <div class="col-lg-9">
                    <div class="card border-0 shadow-lg rounded-4 overflow-hidden">
                        <!-- Header Gradient -->
                        <div class="bg-gradient-primary px-4 py-4">
                            <div class="text-center text-white">
                                <h3 class="fw-semibold mb-2">FORMULIR PENDAFTARAN</h3>
                                <p class="mb-0 opacity-80">Peserta Didik Baru SMA ARH Tahun Ajaran {{ \App\Support\SchoolCalendar::academicYear() }}</p>
                            </div>
                        </div>

                        <div class="card-body p-4 p-md-5">

                            <form
                                action="{{ isset($pendaftaran)
                                    ? route('pendaftaran.update', $pendaftaran->nomor_pendaftaran)
                                    : route('pendaftaran.store') }}"
                                method="POST" enctype="multipart/form-data" id="registrationForm" novalidate>
                                @csrf
                                @if (isset($pendaftaran))
                                    @method('PUT')
                                @endif

                                <!-- Progress Steps -->
                                <div class="mb-5">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div class="step-item active" data-step="1">
                                            <div class="step-circle">1</div>
                                            <div class="step-label">Data Diri</div>
                                        </div>
                                        <div class="step-line flex-grow-1"></div>
                                        <div class="step-item" data-step="2">
                                            <div class="step-circle">2</div>
                                            <div class="step-label">Tempat Tinggal</div>
                                        </div>
                                        <div class="step-line flex-grow-1"></div>
                                        <div class="step-item" data-step="3">
                                            <div class="step-circle">3</div>
                                            <div class="step-label">Pendidikan</div>
                                        </div>
                                        <div class="step-line flex-grow-1"></div>
                                        <div class="step-item" data-step="4">
                                            <div class="step-circle">4</div>
                                            <div class="step-label">Orang Tua</div>
                                        </div>
                                        <div class="step-line flex-grow-1"></div>
                                        <div class="step-item" data-step="5">
                                            <div class="step-circle">5</div>
                                            <div class="step-label">Unggah Dokumen</div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Pesan Error Validasi -->
                                @if ($errors->any())
                                    <div class="alert alert-danger alert-dismissible fade show shadow-sm rounded-3 mb-4"
                                        role="alert">
                                        <div class="d-flex">
                                            <i class="bi bi-exclamation-triangle-fill me-3 fs-4"></i>
                                            <div>
                                                <strong class="d-block mb-1">Terdapat kesalahan dalam pengisian
                                                    form:</strong>
                                                <ul class="mb-0 ps-3">
                                                    @foreach ($errors->all() as $error)
                                                        <li>{{ $error }}</li>
                                                    @endforeach
                                                </ul>
                                            </div>
                                        </div>
                                        <button type="button" class="btn-close" data-bs-dismiss="alert"
                                            aria-label="Close"></button>
                                    </div>
                                @endif

                                <!-- SECTION 1 -->
                                @include('components.form.section-data-diri')

                                <!-- SECTION 2 -->
                                @include('components.form.section-alamat')

                                <!-- SECTION 3 -->
                                @include('components.form.section-pendidikan')

                                <!-- SECTION 4 -->
                                @include('components.form.section-orang-tua')

                                <!-- SECTION 5 -->
                                @include('components.form.section-upload')

                                <!-- Navigation Buttons -->
                                <div class="d-flex justify-content-between align-items-center mt-5 pt-3 border-top">
                                    <button type="button" class="btn btn-outline-secondary px-4" id="prevBtn"
                                        onclick="changeStep(-1)" style="display: none;">
                                        <i class="bi bi-arrow-left me-2"></i>Sebelumnya
                                    </button>
                                    <div class="ms-auto">
                                        <button type="button" class="btn btn-primary px-5" id="nextBtn"
                                            onclick="changeStep(1)">
                                            Selanjutnya<i class="bi bi-arrow-right ms-2"></i>
                                        </button>
                                        <button type="submit" class="btn btn-success px-5" id="submitBtn"
                                            style="display: none;">
                                            Kirim Pendaftaran
                                        </button>
                                    </div>
                                </div>

                            </form>

                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>

    @push('js')
        <script>
            //Step Navigation
            let currentStep = 1;
            const totalSteps = 5;

            function changeStep(direction) {
                const nextStep = currentStep + direction;

                // Batas langkah
                if (nextStep < 1 || nextStep > totalSteps) return;

                // Validasi sebelum lanjut
                if (direction === 1 && !validateSection(currentStep)) {
                    return;
                }

                // Hide section lama
                document.querySelector(`[data-section="${currentStep}"]`).style.display =
                    "none";

                // Update progress bar
                document
                    .querySelector(`.step-item[data-step="${currentStep}"]`)
                    .classList.remove("active");
                document
                    .querySelector(`.step-item[data-step="${currentStep}"]`)
                    .classList.add("completed");

                // Show section baru
                currentStep = nextStep;
                document.querySelector(`[data-section="${currentStep}"]`).style.display =
                    "block";
                document
                    .querySelector(`.step-item[data-step="${currentStep}"]`)
                    .classList.add("active");

                // Update buttons
                updateButtons();
            }

            function updateButtons() {
                const prevBtn = document.getElementById("prevBtn");
                const nextBtn = document.getElementById("nextBtn");
                const submitBtn = document.getElementById("submitBtn");

                if (currentStep === 1) {
                    prevBtn.style.display = "none";
                } else {
                    prevBtn.style.display = "inline-flex";
                }

                if (currentStep === totalSteps) {
                    nextBtn.style.display = "none";
                    submitBtn.style.display = "inline-flex";
                } else {
                    nextBtn.style.display = "inline-flex";
                    submitBtn.style.display = "none";
                }
            }

            function showToast(message, type = "info") {
                alert(message);
            }

            //salin alamat
            function salinAlamat(targetId, checkbox) {
                const alamatSiswa = document.getElementById("alamat");
                const targetTextarea = document.getElementById(targetId);

                if (!alamatSiswa || !targetTextarea) return;

                if (checkbox.checked) {
                    targetTextarea.value = alamatSiswa.value;
                    targetTextarea.setAttribute("readonly", true);
                    targetTextarea.classList.add("bg-light");
                } else {
                    targetTextarea.value = "";
                    targetTextarea.removeAttribute("readonly");
                    targetTextarea.classList.remove("bg-light");
                }
            }

            document.addEventListener("DOMContentLoaded", function() {
                const alamatSiswa = document.getElementById("alamat");
                const ids = ["alamat_ayah", "alamat_ibu", "alamat_wali"];

                if (alamatSiswa) {
                    alamatSiswa.addEventListener("input", function() {
                        ids.forEach((id) => {
                            const checkbox = document.getElementById(id + "_sama");
                            if (checkbox && checkbox.checked) {
                                document.getElementById(id).value = this.value;
                            }
                        });
                    });
                }

                // Initialize step items
                document.querySelectorAll(".step-item").forEach((item, index) => {
                    item.setAttribute("data-step", index + 1);
                });
            });

            const uploadTypes = ["ijazah", "kk", "akta"];
            const maxFileSize = 2 * 1024 * 1024;
            const postLimit = @json(ini_parse_quantity((string) ini_get('post_max_size')));
            const multipartReserve = 64 * 1024;

            function fileError(fileType, message) {
                document.getElementById(`${fileType}_file_error`).textContent = message;
                const input = document.getElementById(`${fileType}_file`);
                input.classList.toggle("is-invalid", Boolean(message));
                input.setAttribute("aria-invalid", String(Boolean(message)));
            }

            function validateUploadTotal() {
                const bytes = uploadTypes.reduce((total, type) =>
                    total + (document.getElementById(`${type}_file`).files[0]?.size ?? 0), 0);
                const allowedBytes = Math.min(3 * maxFileSize,
                    postLimit > 0 ? Math.max(0, postLimit - multipartReserve) : Infinity);
                const error = document.getElementById("spmbUploadError");
                const tooLarge = bytes > allowedBytes;
                error.textContent = tooLarge
                    ? `Total dokumen ${formatFileSize(bytes)} melebihi kapasitas. Perkecil setidaknya satu file sebelum mengirim.`
                    : "";
                return !tooLarge;
            }

            function handleFileUpload(inputId, fileType) {
                const input = document.getElementById(inputId);
                const file = input.files[0];
                fileError(fileType, "");

                if (file) {
                    const allowedTypes = ["application/pdf", "image/jpeg", "image/jpg", "image/png"];
                    let error = "";
                    if (file.size > maxFileSize) {
                        error = `Ukuran file ${formatFileSize(file.size)}. Maksimal 2 MB per dokumen. Pilih file yang lebih kecil.`;
                    } else if (file.type ? !allowedTypes.includes(file.type) : !/\.(pdf|jpe?g|png)$/i.test(file.name)) {
                        error = "Format tidak didukung. Pilih file PDF, JPG, JPEG, atau PNG.";
                    }
                    if (error) {
                        removeFile(fileType);
                        fileError(fileType, error);
                        return false;
                    }

                    // Update tampilan preview
                    const fileNameSpan = document.getElementById(`${fileType}_file_name`);
                    const previewDiv = document.getElementById(`${fileType}_preview`);
                    const previewText = document.getElementById(`${fileType}_preview_text`);

                    if (fileNameSpan) {
                        fileNameSpan.textContent = file.name;
                        fileNameSpan.classList.add("text-success");
                    }

                    if (previewDiv && previewText) {
                        previewText.textContent = `File ${file.name} (${formatFileSize(file.size)}) siap dikirim`;
                        previewDiv.style.display = "block";
                    }

                    validateUploadTotal();
                    return true;
                }
                removeFile(fileType);
                return false;
            }

            function removeFile(fileType) {
                const input = document.getElementById(`${fileType}_file`);
                const fileNameSpan = document.getElementById(`${fileType}_file_name`);
                const previewDiv = document.getElementById(`${fileType}_preview`);

                if (input) input.value = "";
                if (fileNameSpan) {
                    fileNameSpan.textContent = "Belum ada file dipilih";
                    fileNameSpan.classList.remove("text-success");
                }
                if (previewDiv) previewDiv.style.display = "none";
                fileError(fileType, "");
                validateUploadTotal();
            }

            function formatFileSize(bytes) {
                if (bytes === 0) return "0 Bytes";
                const k = 1024;
                const sizes = ["Bytes", "KB", "MB"];
                const i = Math.floor(Math.log(bytes) / Math.log(k));
                return parseFloat((bytes / Math.pow(k, i)).toFixed(2)) + " " + sizes[i];
            }

            // Event listeners untuk upload file
            document.addEventListener("DOMContentLoaded", function() {
                uploadTypes.forEach(type => {
                    const id = `${type}_file`;
                    document.getElementById(id).addEventListener("change", () => handleFileUpload(id, type));
                });
            });

            // Update validateSection function untuk mengecek file upload
            function validateSection(section) {
                const sectionElement = document.querySelector(`[data-section="${section}"]`);
                if (!sectionElement) return true;

                let isValid = true;
                const fields = sectionElement.querySelectorAll("input, select, textarea");

                // 1. VALIDASI INPUT TEKS & ATRIBUT BIASA (Menggunakan for...of agar bisa dihentikan jika error)
                for (const field of fields) {
                    field.classList.remove("is-invalid");
                    const value = field.value.trim();

                    // Lewati pengecekan field file di sini karena punya validasi khusus di bawah
                    if (field.type === "file") continue;

                    // REQUIRED CHECK
                    if (field.hasAttribute("required") && value === "") {
                        field.classList.add("is-invalid");
                        isValid = false;
                        break; // Berhenti mengecek field lain, urus yang kosong ini dulu
                    }

                    // NIK
                    if (field.name === "nik" && value !== "") {
                        const nikPattern = /^\d{16}$/;
                        if (!nikPattern.test(value)) {
                            field.classList.add("is-invalid");
                            showToast("NIK harus 16 digit angka", "error");
                            isValid = false;
                            break;
                        }
                    }

                    // EMAIL
                    if (field.type === "email" && value !== "") {
                        const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                        if (!emailPattern.test(value)) {
                            field.classList.add("is-invalid");
                            showToast("Format email tidak valid", "error");
                            isValid = false;
                            break;
                        }
                    }

                    // NISN
                    if (field.name === "nisn" && value !== "") {
                        const nisnPattern = /^\d{10}$/;
                        if (!nisnPattern.test(value)) {
                            field.classList.add("is-invalid");
                            showToast("NISN harus 10 digit angka", "error");
                            isValid = false;
                            break;
                        }
                    }
                }

                // 2. VALIDASI FILE SECTION 5 (Hanya berjalan jika input teks di atas SUDAH VALID SEMUA)
                if (isValid && section == 5) {
                    const ijazahFile = document.getElementById("ijazah_file");
                    const kkFile = document.getElementById("kk_file");
                    const aktaFile = document.getElementById("akta_file");

                    let fileErrors = [];

                    if (!ijazahFile || !ijazahFile.files || ijazahFile.files.length === 0) {
                        if (ijazahFile) ijazahFile.classList.add("is-invalid");
                        fileErrors.push("- Berkas Ijazah / SKL");
                        isValid = false;
                    }

                    if (!kkFile || !kkFile.files || kkFile.files.length === 0) {
                        if (kkFile) kkFile.classList.add("is-invalid");
                        fileErrors.push("- Berkas Kartu Keluarga (KK)");
                        isValid = false;
                    }

                    if (!aktaFile || !aktaFile.files || aktaFile.files.length === 0) {
                        if (aktaFile) aktaFile.classList.add("is-invalid");
                        fileErrors.push("- Berkas Akta Kelahiran");
                        isValid = false;
                    }

                    if (fileErrors.length > 0) {
                        showToast(
                            "Pendaftaran gagal dikirim!\nHarap unggah dokumen wajib berikut:\n\n" +
                            fileErrors.join("\n"),
                            "error"
                        );
                    }
                }

                // 3. FOCUS & SCROLL TO ERROR
                if (!isValid) {
                    const firstInvalid = sectionElement.querySelector(".is-invalid");
                    if (firstInvalid) {
                        firstInvalid.scrollIntoView({
                            behavior: "smooth",
                            block: "center",
                            rows: "nearest"
                        });
                        setTimeout(() => firstInvalid.focus(), 300);
                    }
                }
                return isValid;
            }
            document.addEventListener("DOMContentLoaded", function() {
                const form = document.getElementById("registrationForm");
                if (form) {
                    form.addEventListener("submit", function(e) {
                        e.preventDefault();
                        if (currentStep !== totalSteps || !validateSection(currentStep)) {
                            return;
                        }
                        const validFiles = uploadTypes.map(type => handleFileUpload(`${type}_file`, type)).every(Boolean);
                        if (!validFiles || !validateUploadTotal()) {
                            const invalid = form.querySelector(".upload-input.is-invalid");
                            if (invalid) {
                                invalid.closest(".upload-wrapper").querySelector(".upload-btn").focus();
                            } else {
                                document.getElementById("spmbUploadError").focus();
                            }
                            return;
                        }
                        form.submit();
                    });
                }
            });
        </script>
    @endpush
@endsection
