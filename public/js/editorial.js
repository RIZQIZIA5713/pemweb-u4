"use strict";
for (const button of document.querySelectorAll("[data-password]")) {
  const input = document.getElementById(button.dataset.password);
  if (!input) continue;
  button.hidden = false;
  button.addEventListener("click", () => {
    const visible = input.type === "password";
    input.type = visible ? "text" : "password";
    button.textContent = visible ? "Sembunyikan" : "Tampilkan";
    button.setAttribute("aria-pressed", String(visible));
  });
}
const editor = document.querySelector("[data-editor]");
if (editor) {
  const title = editor.querySelector("#title"), body = editor.querySelector("#body"), image = editor.querySelector("#image");
  const preview = editor.querySelector("#image-preview"), status = editor.querySelector("#image-status");
  const fallback = preview.dataset.fallback;
  const count = () => {
    editor.querySelector("#title-count").textContent = `${title.value.length}/255 karakter`;
    editor.querySelector("#word-count").textContent = `${body.value.trim() ? body.value.trim().split(/\s+/u).length : 0} kata`;
  };
  let timer, requested = false;
  function updateImage() {
    let url;
    try { url = new URL(image.value.trim()); } catch { url = null; }
    requested = Boolean(url && ["https:", "http:"].includes(url.protocol));
    status.textContent = requested ? "Memuat gambar…" : image.value.trim() ? "URL gambar belum valid. Menampilkan ilustrasi bawaan." : "Ilustrasi bawaan";
    const next = requested ? url.href : fallback;
    if (preview.src === next && preview.complete && preview.naturalWidth && requested) status.textContent = "Pratinjau gambar";
    else preview.src = next;
  }
  preview.addEventListener("load", () => { if (requested) status.textContent = "Pratinjau gambar"; });
  preview.addEventListener("error", () => {
    if (preview.src === fallback) return;
    requested = false;
    status.textContent = "Gambar tidak dapat dimuat. Menampilkan ilustrasi bawaan.";
    preview.src = fallback;
  });
  image.addEventListener("input", () => { clearTimeout(timer); timer = setTimeout(updateImage, 350); });
  title.addEventListener("input", count); body.addEventListener("input", count);
  count(); updateImage();
  const snapshot = () => JSON.stringify([title.value, image.value, body.value]);
  const initial = snapshot();
  let submitting = false;
  editor.addEventListener("submit", () => { submitting = true; });
  window.addEventListener("beforeunload", event => {
    if (!submitting && snapshot() !== initial) { event.preventDefault(); event.returnValue = ""; }
  });
}
