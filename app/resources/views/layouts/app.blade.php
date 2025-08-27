<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Zifala - Geographic Distance Calculator</title>
    @livewireStyles
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary-color: #232f3e;
            --secondary-color: #37475a;
            --accent-color: #ff9900;
            --success-color: #00a651;
            --warning-color: #f90;
            --error-color: #d13212;
            --text-primary: #16161f;
            --text-secondary: #545b64;
            --text-muted: #6b7280;
            --bg-primary: #ffffff;
            --bg-secondary: #f8f9fa;
            --bg-tertiary: #f1f3f4;
            --border-color: #e1e5e9;
            --shadow-sm: 0 1px 2px 0 rgba(0, 0, 0, 0.05);
            --shadow-md: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
            --shadow-lg: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
            --radius: 8px;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }

        body { font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif; background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%); color: var(--text-primary); line-height: 1.6; min-height: 100vh; }

        .container { max-width: 1200px; margin: 0 auto; padding: 0 1rem; }

        .header { background: var(--primary-color); color: white; padding: 1.5rem 0; box-shadow: var(--shadow-lg); position: sticky; top: 0; z-index: 100; }
        .header-content { display: flex; align-items: center; justify-content: space-between; }
        .logo { font-size: 1.75rem; font-weight: 700; color: var(--accent-color); }
        .logo-subtitle { font-size: 0.875rem; color: #a8a8a8; margin-top: 0.25rem; }

        .main-content { padding: 2rem 0; }

        .card { background: var(--bg-primary); border-radius: var(--radius); box-shadow: var(--shadow-md); border: 1px solid var(--border-color); overflow: hidden; }
        .card-header { background: var(--bg-secondary); padding: 1.5rem; border-bottom: 1px solid var(--border-color); }
        .card-title { font-size: 1.25rem; font-weight: 600; color: var(--text-primary); margin-bottom: 0.5rem; }
        .card-subtitle { color: var(--text-secondary); font-size: 0.875rem; }
        .card-body { padding: 1.5rem; }

        .btn { display: inline-flex; align-items: center; justify-content: center; padding: 0.75rem 1.5rem; border: none; border-radius: var(--radius); font-weight: 500; font-size: 0.875rem; cursor: pointer; transition: all 0.2s ease; text-decoration: none; gap: 0.5rem; }
        .btn-primary { background: var(--accent-color); color: white; }
        .btn-primary:hover { background: #e68900; transform: translateY(-1px); box-shadow: var(--shadow-md); }
        .btn-secondary { background: var(--bg-secondary); color: var(--text-primary); border: 1px solid var(--border-color); }
        .btn-secondary:hover { background: var(--bg-tertiary); border-color: var(--text-muted); }
        .btn-success { background: var(--success-color); color: white; }
        .btn-success:hover { background: #008f47; transform: translateY(-1px); box-shadow: var(--shadow-md); }

        .form-group { margin-bottom: 1.5rem; }
        .form-label { display: block; margin-bottom: 0.5rem; font-weight: 500; color: var(--text-primary); }
        .form-select { width: 100%; padding: 0.75rem; border: 1px solid var(--border-color); border-radius: var(--radius); background: var(--bg-primary); font-size: 0.875rem; transition: border-color 0.2s ease; }
        .form-select:focus { outline: none; border-color: var(--accent-color); box-shadow: 0 0 0 3px rgba(255, 153, 0, 0.1); }

        .table-container { overflow-x: auto; border-radius: var(--radius); border: 1px solid var(--border-color); }
        .table { width: 100%; border-collapse: collapse; background: var(--bg-primary); }
        .table th { background: var(--bg-secondary); padding: 1rem; text-align: left; font-weight: 600; color: var(--text-primary); border-bottom: 1px solid var(--border-color); }
        .table td { padding: 1rem; border-bottom: 1px solid var(--border-color); color: var(--text-secondary); }
        .table tr:hover { background: var(--bg-secondary); }

        .grid { display: grid; gap: 2rem; }
        .grid-cols-1 { grid-template-columns: 1fr; }
        .grid-cols-2 { grid-template-columns: repeat(2, 1fr); }
        .grid-cols-3 { grid-template-columns: repeat(3, 1fr); }

        @media (max-width: 768px) { .grid-cols-2, .grid-cols-3 { grid-template-columns: 1fr; } .header-content { flex-direction: column; gap: 1rem; text-align: center; } }

        .loading-spinner { display: inline-block; width: 20px; height: 20px; border: 2px solid var(--border-color); border-radius: 50%; border-top-color: var(--accent-color); animation: spin 1s ease-in-out infinite; }
        @keyframes spin { to { transform: rotate(360deg); } }
        .empty-state { text-align: center; padding: 3rem 1rem; color: var(--text-muted); }
        .empty-state-icon { font-size: 3rem; margin-bottom: 1rem; opacity: 0.5; }
    </style>
</head>
<body>
    <header class="header">
        <div class="container">
            <div class="header-content">
                <div>
                    <div class="logo">🌍 Zifala</div>
                    <div class="logo-subtitle">Geographic Distance Calculator</div>
                </div>
                <div style="color: #a8a8a8; font-size: 0.875rem;">Powered by Laravel & Livewire</div>
            </div>
        </div>
    </header>

    <main class="main-content">
        <div class="container">
            @yield('content')
        </div>
    </main>

    @livewireScripts
    <script src="https://code.jquery.com/jquery-3.7.1.min.js" integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>
    <script>
        $(document).ready(function() {
            let es = null;

            // Delegated binding works across Livewire updates
            $(document).on('click', '#calculate-btn', function() {
                const selected = $('#country-select').val() || [];
                // alert('Clicked (delegated): ' + selected.length + ' selected');
            });
        // $(document).on('click', '[data-action="calculate"]', function() {
        //     const selected = $('select[multiple][wire\:model="selected"]').val() || [];
        //     console.log('Delegated click, selected count =', selected.length);
        // });

            window.addEventListener('start-sse', (e) => {
                const countries = Array.isArray(e.detail?.countries) ? e.detail.countries : [];
                if (es) { es.close(); es = null; }
                if (countries.length < 2) { return; }
                const url = '/api/stream/distances?countries=' + encodeURIComponent(JSON.stringify(countries));
                es = new EventSource(url);
                es.onmessage = (ev) => {
                    try {
                        const data = JSON.parse(ev.data);
                        if (window.Livewire) { window.Livewire.emit('sseProgress', data); }
                    } catch (err) { console.error('SSE parse error', err); }
                };
                es.addEventListener('done', () => { if (es) { es.close(); es = null; } });
                es.onerror = () => { if (es) { es.close(); es = null; } };
            });

            window.addEventListener('download-csv', async (e) => {
                const pairs = Array.isArray(e.detail?.pairs) ? e.detail.pairs : [];
                if (pairs.length === 0) { return; }
                try {
                    const res = await fetch('/api/download-csv', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                        },
                        body: JSON.stringify({ pairs })
                    });
                    const blob = await res.blob();
                    const url = URL.createObjectURL(blob);
                    const a = document.createElement('a');
                    const disp = res.headers.get('Content-Disposition') || '';
                    const m = disp.match(/filename=\"?([^\";]+)\"?/i);
                    a.href = url; a.download = m ? m[1] : 'distances.csv';
                    document.body.appendChild(a); a.click(); a.remove(); URL.revokeObjectURL(url);
                } catch (e) { console.error('Download failed', e); }
            });

            window.addEventListener('debug-alert', (e) => {
                const message = e.detail?.message || 'Button clicked';
                alert(message);
            });
        });
    </script>
</body>
</html>


