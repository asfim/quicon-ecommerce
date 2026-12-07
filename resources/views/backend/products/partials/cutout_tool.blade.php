{{--
    AI cut-out of the product's Main Image, made in the admin's browser with
    @imgly/background-removal (model loaded from CDN on first use, then cached).
    The transparent PNG is posted as `cutout_image` and shown on the homepage display box.

    @param \App\Models\Product|null $product
--}}
@php
    $existingCutoutUrl = isset($product) ? $product->cutout_image_url : null;
@endphp
<div class="cutout-tool mt-3" id="cutoutTool" data-has-existing="{{ $existingCutoutUrl ? 1 : 0 }}">
    <input type="file" name="cutout_image" id="cutoutImageInput" accept="image/png" hidden>

    <div class="d-flex align-items-center gap-2 flex-wrap">
        <span class="fw-semibold small"><i class="bi bi-magic me-1 text-success"></i>Homepage cut-out</span>
        <button type="button" class="btn btn-sm btn-outline-success" id="cutoutGenerateBtn">
            <i class="bi bi-scissors me-1"></i>Remove background
        </button>
        <span class="small text-muted" id="cutoutStatus">
            @if($existingCutoutUrl)
                Cut-out ready.
            @else
                The background is removed automatically when you choose a Main Image.
            @endif
        </span>
    </div>

    <div class="progress mt-2" id="cutoutProgress" style="height:4px; display:none;">
        <div class="progress-bar bg-success" id="cutoutProgressBar" style="width:0%"></div>
    </div>

    <div class="cutout-preview mt-2" id="cutoutPreviewWrap" style="{{ $existingCutoutUrl ? '' : 'display:none;' }}">
        <img id="cutoutPreviewImg" src="{{ $existingCutoutUrl ?? '' }}" alt="Cut-out preview">
    </div>
</div>

<style>
    .cutout-tool { border: 1px dashed #F5C6D4; border-radius: 12px; padding: 10px 12px; background: #FDF7F9; }
    .cutout-preview { display: inline-block; padding: 10px 14px 0; border-radius: 10px; background: linear-gradient(180deg, #FCF1F4 0%, #F6DDE5 70%, #EBC4D0 100%); }
    .cutout-preview img { display: block; max-height: 110px; max-width: 220px; object-fit: contain; filter: drop-shadow(0 4px 4px rgba(70,24,38,.28)); }
</style>

<script type="module">
    const BG_REMOVAL_URL = 'https://cdn.jsdelivr.net/npm/@imgly/background-removal@1.7.0/+esm';

    const tool = document.getElementById('cutoutTool');
    const input = document.getElementById('cutoutImageInput');
    const status = document.getElementById('cutoutStatus');
    const generateBtn = document.getElementById('cutoutGenerateBtn');
    const progressWrap = document.getElementById('cutoutProgress');
    const progressBar = document.getElementById('cutoutProgressBar');
    const previewWrap = document.getElementById('cutoutPreviewWrap');
    const previewImg = document.getElementById('cutoutPreviewImg');
    const mainInput = document.getElementById('mainImageInput');
    const form = tool.closest('form');

    let running = false;
    let runId = 0;

    const setStatus = (text, tone = 'muted') => {
        status.className = 'small text-' + tone;
        status.textContent = text;
    };

    const clearCutout = (message) => {
        runId++;
        running = false;
        input.value = '';
        previewWrap.style.display = 'none';
        previewImg.removeAttribute('src');
        progressWrap.style.display = 'none';
        generateBtn.disabled = false;
        setStatus(message || 'The background is removed automatically when you choose a Main Image.');
    };

    /** The current main image: a newly chosen file, or the saved one on the edit page. */
    const currentMainSource = () => {
        if (mainInput && mainInput.files && mainInput.files[0]) {
            return mainInput.files[0];
        }
        const removed = document.getElementById('removeMainImageInput');
        const saved = document.getElementById('mainImageImg');
        if (saved && saved.src && !(removed && removed.value === '1')) {
            return saved.src;
        }
        return null;
    };

    /**
     * Clean the AI mask: drop faint ghosts and specks, cut thin leftovers (e.g. a bracelet
     * chain) by keeping only the largest solid region, then crop tight to the shoe.
     */
    async function refineCutout(blob) {
        const bitmap = await createImageBitmap(blob);
        const scale = Math.min(1, 1200 / Math.max(bitmap.width, bitmap.height));
        const w = Math.max(1, Math.round(bitmap.width * scale));
        const h = Math.max(1, Math.round(bitmap.height * scale));
        const canvas = document.createElement('canvas');
        canvas.width = w;
        canvas.height = h;
        const ctx = canvas.getContext('2d', { willReadFrequently: true });
        ctx.drawImage(bitmap, 0, 0, w, h);
        const imageData = ctx.getImageData(0, 0, w, h);
        const data = imageData.data;
        const total = w * h;

        // Solid mask + crush faint alpha
        const solid = new Uint8Array(total);
        for (let p = 0; p < total; p++) {
            const a = data[p * 4 + 3];
            if (a < 40) {
                data[p * 4 + 3] = 0;
            }
            solid[p] = a >= 128 ? 1 : 0;
        }

        // Morphological opening (square erode then dilate) separates thin attachments
        const r = Math.max(2, Math.round(Math.max(w, h) * 0.006));
        const morph = (src, keepIfAll) => {
            const tmp = new Uint8Array(total);
            const out = new Uint8Array(total);
            for (let y = 0; y < h; y++) {
                for (let x = 0; x < w; x++) {
                    let v = keepIfAll ? 1 : 0;
                    for (let k = -r; k <= r; k++) {
                        const xx = x + k;
                        const s = xx < 0 || xx >= w ? 0 : src[y * w + xx];
                        if (keepIfAll && !s) { v = 0; break; }
                        if (!keepIfAll && s) { v = 1; break; }
                    }
                    tmp[y * w + x] = v;
                }
            }
            for (let x = 0; x < w; x++) {
                for (let y = 0; y < h; y++) {
                    let v = keepIfAll ? 1 : 0;
                    for (let k = -r; k <= r; k++) {
                        const yy = y + k;
                        const s = yy < 0 || yy >= h ? 0 : tmp[yy * w + x];
                        if (keepIfAll && !s) { v = 0; break; }
                        if (!keepIfAll && s) { v = 1; break; }
                    }
                    out[y * w + x] = v;
                }
            }
            return out;
        };
        const eroded = morph(solid, true);

        // Largest connected region of the eroded mask = the shoe
        const label = new Int32Array(total);
        const queue = new Int32Array(total);
        let best = 0;
        let bestSize = 0;
        let next = 0;
        for (let start = 0; start < total; start++) {
            if (!eroded[start] || label[start]) {
                continue;
            }
            next++;
            let head = 0;
            let tail = 0;
            label[start] = next;
            queue[tail++] = start;
            while (head < tail) {
                const p = queue[head++];
                const x = p % w;
                if (x > 0 && eroded[p - 1] && !label[p - 1]) { label[p - 1] = next; queue[tail++] = p - 1; }
                if (x < w - 1 && eroded[p + 1] && !label[p + 1]) { label[p + 1] = next; queue[tail++] = p + 1; }
                if (p >= w && eroded[p - w] && !label[p - w]) { label[p - w] = next; queue[tail++] = p - w; }
                if (p < total - w && eroded[p + w] && !label[p + w]) { label[p + w] = next; queue[tail++] = p + w; }
            }
            if (tail > bestSize) {
                bestSize = tail;
                best = next;
            }
        }
        if (!best) {
            throw new Error('No product found in the image.');
        }

        const main = new Uint8Array(total);
        for (let p = 0; p < total; p++) {
            main[p] = label[p] === best ? 1 : 0;
        }
        const keep = morph(main, false); // dilate back to the shoe's true edges

        let minX = w, minY = h, maxX = -1, maxY = -1;
        for (let p = 0; p < total; p++) {
            const o = p * 4 + 3;
            if (!keep[p]) {
                data[o] = 0;
                continue;
            }
            if (data[o] > 24) {
                const x = p % w;
                const y = (p - x) / w;
                if (x < minX) { minX = x; }
                if (x > maxX) { maxX = x; }
                if (y < minY) { minY = y; }
                if (y > maxY) { maxY = y; }
            }
        }
        ctx.putImageData(imageData, 0, 0);

        const pad = 2;
        minX = Math.max(0, minX - pad);
        minY = Math.max(0, minY - pad);
        maxX = Math.min(w - 1, maxX + pad);
        maxY = Math.min(h - 1, maxY + pad);
        const out = document.createElement('canvas');
        out.width = maxX - minX + 1;
        out.height = maxY - minY + 1;
        out.getContext('2d').drawImage(canvas, minX, minY, out.width, out.height, 0, 0, out.width, out.height);

        return await new Promise((resolve, reject) => {
            out.toBlob((b) => (b ? resolve(b) : reject(new Error('Could not encode PNG.'))), 'image/png');
        });
    }

    async function generate(source) {
        if (!source) {
            setStatus('Choose a Main Image first.', 'danger');
            return;
        }
        const myRun = ++runId;
        running = true;
        generateBtn.disabled = true;
        progressWrap.style.display = '';
        progressBar.style.width = '5%';
        setStatus('Loading the background-removal AI (first time only, about 80 MB)…');

        try {
            const { removeBackground } = await import(BG_REMOVAL_URL);
            if (myRun !== runId) { return; }

            const raw = await removeBackground(source, {
                model: 'isnet_fp16',
                output: { format: 'image/png' },
                progress: (key, current, totalBytes) => {
                    if (myRun !== runId || !totalBytes) { return; }
                    const pct = Math.round((current / totalBytes) * 100);
                    progressBar.style.width = Math.max(5, Math.min(95, pct)) + '%';
                    if (key.startsWith('fetch')) {
                        setStatus('Downloading AI model… ' + pct + '%');
                    } else {
                        setStatus('Removing background…');
                    }
                },
            });
            if (myRun !== runId) { return; }

            setStatus('Cleaning up edges…');
            const refined = await refineCutout(raw);
            if (myRun !== runId) { return; }

            const file = new File([refined], 'cutout.png', { type: 'image/png' });
            const transfer = new DataTransfer();
            transfer.items.add(file);
            input.files = transfer.files;

            previewImg.src = URL.createObjectURL(refined);
            previewWrap.style.display = '';
            progressBar.style.width = '100%';
            setStatus('Background removed. It will be saved with the product.', 'success');
        } catch (error) {
            if (myRun !== runId) { return; }
            input.value = '';
            setStatus('Could not remove the background: ' + (error && error.message ? error.message : error), 'danger');
        } finally {
            if (myRun === runId) {
                running = false;
                generateBtn.disabled = false;
                setTimeout(() => { progressWrap.style.display = 'none'; }, 600);
            }
        }
    }

    generateBtn.addEventListener('click', () => generate(currentMainSource()));

    if (mainInput) {
        mainInput.addEventListener('change', () => {
            if (mainInput.files && mainInput.files[0]) {
                generate(mainInput.files[0]);
            } else {
                clearCutout();
            }
        });
    }

    // Removing the saved main image (edit page) also drops its cut-out
    const removeMainInput = document.getElementById('removeMainImageInput');
    if (removeMainInput && typeof window.removeMainImage === 'function') {
        const originalRemove = window.removeMainImage;
        window.removeMainImage = function () {
            originalRemove.apply(this, arguments);
            clearCutout('Main image removed.');
        };
    }

    // Do not save while the cut-out is still being made
    if (form) {
        form.addEventListener('submit', (event) => {
            if (running) {
                event.preventDefault();
                event.stopImmediatePropagation();
                setStatus('Please wait: still removing the background…', 'danger');
                tool.scrollIntoView({ behavior: 'smooth', block: 'center' });
            }
        }, true);
    }
</script>
