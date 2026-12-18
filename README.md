# CropDoctor static demo

This is a plain HTML, CSS, and JavaScript frontend based on the CropDoctor website. It has no PHP, build step, database, or server requirements.

## Run locally

Open `index.html` in a browser. For local preview, you can also run `python -m http.server 8000` from this folder and visit `http://localhost:8000`.

## Deploy with GitHub Pages

1. Create a **public** GitHub repository and upload all files in this folder to its root. Keep the `images` folder alongside `index.html`.
2. In the repository, open **Settings → Pages**.
3. Under **Build and deployment**, choose **Deploy from a branch**.
4. Choose the `main` branch and `/ (root)`, then click **Save**.
5. Wait for the Pages deployment to finish. GitHub will show the website URL in the Pages settings.

## Demo limitations

The site is static. Sign-in and registration do not create accounts. Crop photo selection only previews the image locally; it does not upload or diagnose it. Crop suggestions are illustrative educational samples, not agronomic advice. No user data is sent to or stored by the site.
