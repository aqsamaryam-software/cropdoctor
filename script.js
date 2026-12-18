const menuButton = document.querySelector(".menu-toggle");
const navLinks = document.querySelector(".nav-links");

menuButton.addEventListener("click", () => {
  const isOpen = navLinks.classList.toggle("open");
  menuButton.setAttribute("aria-expanded", String(isOpen));
});

navLinks.addEventListener("click", (event) => {
  if (event.target.closest("a")) {
    navLinks.classList.remove("open");
    menuButton.setAttribute("aria-expanded", "false");
  }
});

document.querySelector("#year").textContent = new Date().getFullYear();

document.querySelector("#crop-photo").addEventListener("change", (event) => {
  const file = event.target.files[0];
  const preview = document.querySelector("#photo-preview");
  const message = document.querySelector("#photo-message");
  if (!file) {
    preview.hidden = true;
    preview.removeAttribute("src");
    message.textContent = "This demo only previews the selected image; it does not detect crop diseases.";
    return;
  }
  if (!file.type.startsWith("image/")) {
    event.target.value = "";
    preview.hidden = true;
    message.textContent = "Please choose an image file.";
    return;
  }
  preview.src = URL.createObjectURL(file);
  preview.hidden = false;
  message.textContent = "Image preview only. The file stays in your browser and is not uploaded or analyzed.";
});

const sampleCrops = {
  sandy: { cool: ["Carrot", "Peas"], warm: ["Millet", "Groundnut"], rainy: ["Millet"] },
  clay: { cool: ["Wheat", "Peas"], warm: ["Rice"], rainy: ["Rice"] },
  loamy: { cool: ["Wheat", "Potato"], warm: ["Maize", "Tomato"], rainy: ["Rice", "Maize"] },
  silt: { cool: ["Wheat", "Peas"], warm: ["Maize"], rainy: ["Rice"] },
  sandy_loam: { cool: ["Wheat", "Potato"], warm: ["Groundnut", "Maize"], rainy: ["Maize"] },
};

document.querySelector("#recommendation-form").addEventListener("submit", (event) => {
  event.preventDefault();
  const soil = document.querySelector("#soil").value;
  const season = document.querySelector("#season").value;
  const water = document.querySelector("#water").value;
  const crops = sampleCrops[soil]?.[season] ?? [];
  const result = document.querySelector("#recommendation-result");
  const cropList = crops.map((crop) => `<li>${crop}</li>`).join("");
  result.innerHTML = `<h3>Sample options (not a personalized recommendation)</h3><ul>${cropList}</ul><p>Water availability selected: ${water}. Verify crop suitability with local agricultural experts and soil testing.</p>`;
  result.hidden = false;
});

document.querySelectorAll(".demo-auth").forEach((button) => {
  button.addEventListener("click", () => {
    button.nextElementSibling.textContent = "This is a static demo. Sign-in and registration are not connected, and no account data was sent or saved.";
  });
});
