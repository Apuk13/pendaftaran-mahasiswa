const steps = [
  "data-diri.html",
  "data-keluarga.html",
  "pendidikan.html",
  "dokumen.html",
  "pilihan.html",
  "validasi.html",
];

let currentStep = 0;
function updateStep() {
  const iframe = document.getElementById("formFrame");
  iframe.src = steps[currentStep];
  document.querySelectorAll(".steps li").forEach((el, idx) => {
    el.classList.toggle("active", idx === currentStep);
  });

  const backBtn = document.querySelector(".btn-container button:first-child");
  const nextBtn = document.querySelector(".btn-container button:last-child"); // ✅ tambahkan ini

  if (currentStep === 0) {
    backBtn.style.display = "none";
  } else {
    backBtn.style.display = "inline-block";
  }

  if (currentStep === steps.length - 1) {
    nextBtn.textContent = "Submit";
    nextBtn.setAttribute("onclick", "submitForm()");
  } else {
    nextBtn.textContent = "Selanjutnya";
    nextBtn.setAttribute("onclick", "validateStep()"); // ✅ ubah ke validasi
  }
}

function validateStep() {
  const iframe = document.getElementById("formFrame");
  const iframeWindow = iframe.contentWindow;
  const currentSrc = iframe.getAttribute("src");

  if (currentSrc.includes("data-diri.html")) {
    if (typeof iframeWindow.validateForm === "function") {
      const isValid = iframeWindow.validateForm();
      if (isValid) nextStep();
    }
  }
}

function nextStep() {
  if (currentStep < steps.length - 1) {
    currentStep++;
    updateStep();
  }
}

function prevStep() {
  if (currentStep > 0) {
    currentStep--;
    updateStep();
  }
}

function submitForm() {
  alert("Form berhasil disubmit!");
}

updateStep();

/*function updateStep() {
  document.getElementById("formFrame").src = steps[currentStep];
  document.querySelectorAll(".steps li").forEach((el, idx) => {
    el.classList.toggle("active", idx === currentStep);
  });

  // 👇 Perubahan ada di bagian ini
  const backBtn = document.querySelector(".btn-container button:first-child");
  if (currentStep === 0) {
    backBtn.style.display = "none"; // Sembunyikan tombol Kembali di Data Diri
  } else {
    backBtn.style.display = "inline-block"; // Munculkan tombol Kembali mulai Data Keluarga
  }

  if (currentStep === steps.length - 1) {
    nextBtn.textContent = "Submit";
    nextBtn.setAttribute("onclick", "submitForm()");
  } else {
    nextBtn.textContent = "Selanjutnya";
    nextBtn.setAttribute("onclick", "nextStep()");
  }
}

function nextStep() {
  if (currentStep < steps.length - 1) {
    currentStep++;
    updateStep();
  }
}

function prevStep() {
  if (currentStep > 0) {
    currentStep--;
    updateStep();
  }
}*/

/*function validateStep() {
  let valid = true;

  // reset error message
  document.querySelectorAll(".error").forEach((el) => (el.innerText = ""));

  // ambil input hanya untuk step yang sedang aktif
  const currentStep = document.querySelector(".form-step.active");

  // contoh validasi: nama dan email di step 1
  if (currentStep.id === "step1") {
    const name = document.getElementById("name").value.trim();
    const email = document.getElementById("email").value.trim();

    if (name === "") {
      document.getElementById("errorName").innerText = "Nama wajib diisi.";
      valid = false;
    }

    if (email === "") {
      document.getElementById("errorEmail").innerText = "Email wajib diisi.";
      valid = false;
    } else if (!/^[^ ]+@[^ ]+\.[a-z]{2,3}$/.test(email)) {
      document.getElementById("errorEmail").innerText =
        "Format email tidak valid.";
      valid = false;
    }
  }

  // contoh validasi untuk step 2
  if (currentStep.id === "step2") {
    const nik = document.getElementById("nik").value.trim();
    if (!/^[0-9]{16}$/.test(nik)) {
      document.getElementById("errorNik").innerText =
        "NIK harus 16 digit angka.";
      valid = false;
    }
  }

  // kalau valid, baru lanjut ke step berikutnya
  if (valid) nextStep();
}*/

/*function validateStep() {
  const iframe = document.getElementById("formFrame"); // iframe utama
  const iframeWindow = iframe.contentWindow; // akses ke dalam iframe
  const currentSrc = iframe.getAttribute("src");

  // 🔹 kalau halaman aktif adalah data-diri.html
  if (currentSrc.includes("data-diri.html")) {
    // pastikan fungsi validateForm() ada di dalam iframe
    if (typeof iframeWindow.validateForm === "function") {
      const isValid = iframeWindow.validateForm(); // panggil validasi di dalam iframe

      // kalau valid, baru lanjut ke step berikutnya
      if (isValid) {
        nextStep();
      }
    } else {
      console.warn("validateForm() tidak ditemukan di dalam iframe.");
    }
  }

  // 🔹 nanti bisa kamu tambahkan lagi validasi lain per halaman:
  // else if (currentSrc.includes("data-keluarga.html")) { ... }
}

function submitForm() {
  alert("Form berhasil disubmit!");
  // nanti bisa diganti proses kirim data beneran
}
updateStep();*/
