<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Error 500 - Error Interno del Servidor | Sopórtec</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-[#0e1116] text-white font-mono min-h-screen flex items-center justify-center p-4">
    <div class="max-w-lg w-full bg-[#141920] border border-[#588157] rounded-lg p-8 shadow-2xl space-y-6">
        <div class="flex items-center justify-between border-b border-[#2d3038] pb-4">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 bg-[#588157] text-white font-bold flex items-center justify-center rounded text-sm">SF</div>
                <div>
                    <span class="font-bold uppercase tracking-wider block text-sm">TECNOFIX // SOPÓRTEC</span>
                    <span class="text-xs text-[#a3b18a]">INCIDENCIA TÉCNICA EN EL PROCESO</span>
                </div>
            </div>
            <span class="px-3 py-1 bg-rose-950/80 border border-rose-500/60 text-rose-400 font-extrabold text-lg rounded">
                500
            </span>
        </div>

        <div class="space-y-2">
            <h1 class="text-xl font-bold uppercase tracking-wide text-white">Error Interno del Servidor</h1>
            <p class="text-sm text-[#a3b18a] leading-relaxed">Ocurrió una falla inesperada al procesar tu solicitud. Nuestro equipo técnico ha registrado el evento.</p>
        </div>

        <div class="pt-4 border-t border-[#2d3038] flex flex-wrap gap-3 justify-between items-center">
            <button type="button" onclick="history.back()"
                class="px-4 py-2 bg-[#1e242d] border border-[#588157] text-[#a3b18a] hover:bg-[#588157] hover:text-white rounded text-xs font-bold uppercase transition-colors cursor-pointer">
                ← Volver Atrás
            </button>
            <a href="{{ url('/') }}"
                class="px-5 py-2 bg-[#588157] text-white hover:bg-[#a3b18a] hover:text-[#1d2e26] rounded text-xs font-bold uppercase transition-colors">
                Ir al Inicio
            </a>
        </div>
    </div>
</body>
</html>