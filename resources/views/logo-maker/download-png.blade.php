<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><meta name="robots" content="noindex,nofollow">
<title>Preparing your PNG…</title>
<style>body{font-family:system-ui,sans-serif;display:grid;place-items:center;min-height:100vh;margin:0;background:#FBF8F3;color:#14110F;text-align:center}a{color:inherit}</style>
</head>
<body>
<main>
    <p id="msg" role="status">Preparing {{ $filename }} ({{ $width }}px wide)…</p>
    <p><a href="{{ route('logo-maker.packages', $design) }}">Back to your design</a></p>
</main>
<script type="application/json" id="svg">{!! json_encode($svg, JSON_HEX_TAG | JSON_HEX_AMP) !!}</script>
<script>
(async () => {
    const msg = document.getElementById('msg');
    try {
        const svg = JSON.parse(document.getElementById('svg').textContent);
        const width = {{ $width }}, height = Math.round(width * 400 / 600);
        const url = URL.createObjectURL(new Blob([svg], { type: 'image/svg+xml' }));
        const img = new Image();
        img.decoding = 'sync';
        await new Promise((ok, fail) => { img.onload = ok; img.onerror = fail; img.src = url; });
        await new Promise((r) => setTimeout(r, 150)); // let embedded fonts settle
        const canvas = Object.assign(document.createElement('canvas'), { width, height });
        canvas.getContext('2d').drawImage(img, 0, 0, width, height);
        URL.revokeObjectURL(url);
        canvas.toBlob((blob) => {
            const a = Object.assign(document.createElement('a'), { href: URL.createObjectURL(blob), download: @json($filename) });
            document.body.appendChild(a); a.click();
            msg.textContent = 'Your PNG has downloaded. You can close this tab.';
        }, 'image/png');
    } catch (e) {
        msg.textContent = 'Sorry — your browser could not create the PNG. Please try another browser or contact support.';
    }
})();
</script>
</body>
</html>
