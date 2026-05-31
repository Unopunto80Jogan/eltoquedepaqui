<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name') }}</title>
    <!-- Cargamos CSS y JS correctamente -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body class="bg-slate-50 antialiased font-sans">
    <div class="min-h-screen">
        {{ $slot }}
    </div>
    @livewireScripts
<script>
let mediaRecorder; let audioChunks = [];
async function startRecording() {
    const stream = await navigator.mediaDevices.getUserMedia({ audio: true });
    mediaRecorder = new MediaRecorder(stream);
    mediaRecorder.ondataavailable = event => audioChunks.push(event.data);
    mediaRecorder.onstop = async () => {
        const audioBlob = new Blob(audioChunks, { type: "audio/mpeg" });
        alert("¡Nota de voz guardada con éxito!");
    };
    mediaRecorder.start();
}
</script>
@stack('scripts')
</body>
</html>
