<style>

    :root {
        --ink:        #10241f;
        --jade:       #1f7a5c;
        --jade-light: #e8f2ed;
        --surface:    #f6f8f5;
        --line:       #e2e8e3;
        --text:       #1d2b27;
        --muted:      #667a73;
        --danger:     #b4463f;
    }

    * { box-sizing: border-box; margin: 0; padding: 0; }

    body {
        font-family: "Plus Jakarta Sans", system-ui, -apple-system, "Segoe UI", sans-serif;
        background: var(--surface);
        color: var(--text);
        font-size: 15px;
        line-height: 1.6;
        -webkit-font-smoothing: antialiased;
    }

    :focus-visible { outline: 2px solid var(--jade); outline-offset: 2px; }

    .split {
        min-height: 100vh;
        display: grid;
        grid-template-columns: 1.05fr 1fr;
    }

    /* kolom foto */

    .visual {
        position: relative;
        background: var(--ink);
        display: flex;
        align-items: flex-end;
        padding: 46px;
        overflow: hidden;
    }

    .visual img {
        position: absolute;
        inset: 0;
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .visual-veil {
        position: absolute;
        inset: 0;
        background: linear-gradient(to top, rgba(10,26,22,.94) 10%, rgba(10,26,22,.6) 55%, rgba(10,26,22,.35) 100%);
    }

    .visual-body { position: relative; max-width: 30ch; color: #fff; }

    .visual-body h2 {
        font-family: "Fraunces", Georgia, serif;
        font-weight: 500;
        font-size: 31px;
        line-height: 1.18;
        letter-spacing: -.01em;
        margin-bottom: 12px;
    }

    .visual-body p { color: #cfdcd7; font-size: 14.5px; }

    /* kolom form */

    .panel {
        display: grid;
        place-items: center;
        padding: 46px 32px;
        background: #fff;
    }

    .panel-inner { width: 100%; max-width: 384px; }

    .mark { display: flex; align-items: center; gap: 11px; margin-bottom: 34px; }

    .mark img { width: 40px; height: 40px; border-radius: 11px; object-fit: cover; }

    .mark-name { font-family: "Fraunces", Georgia, serif; font-size: 17px; color: var(--ink); line-height: 1.1; }

    .mark-sub { font-size: 12px; color: var(--jade); }

    h1 {
        font-family: "Fraunces", Georgia, serif;
        font-weight: 500;
        font-size: 27px;
        color: var(--ink);
        letter-spacing: -.01em;
    }

    .sub { color: var(--muted); font-size: 14px; margin: 6px 0 24px; }

    label {
        display: block;
        font-size: 13.5px;
        font-weight: 600;
        margin-bottom: 7px;
    }

    input, select {
        width: 100%;
        padding: 12px 14px;
        border: 1px solid var(--line);
        border-radius: 11px;
        font: inherit;
        font-size: 14.5px;
        background: #fcfdfc;
        color: var(--text);
        margin-bottom: 17px;
        transition: border-color .16s ease, box-shadow .16s ease;
    }

    input::placeholder { color: #9aaca5; }

    input:focus, select:focus {
        outline: none;
        border-color: var(--jade);
        box-shadow: 0 0 0 3px var(--jade-light);
    }

    .row { display: grid; grid-template-columns: 1fr 1fr; gap: 14px; }

    .btn {
        width: 100%;
        padding: 13px;
        border: 0;
        border-radius: 11px;
        background: var(--jade);
        color: #fff;
        font: inherit;
        font-weight: 600;
        font-size: 15px;
        cursor: pointer;
        margin-top: 4px;
        transition: background .18s ease;
    }

    .btn:hover { background: #17624a; }

    .alert {
        border-left: 3px solid var(--danger);
        background: #fbeeed;
        color: #7d2f2a;
        padding: 12px 16px;
        border-radius: 10px;
        font-size: 13.5px;
        margin-bottom: 20px;
    }

    .foot { margin-top: 22px; font-size: 14px; color: var(--muted); }

    .foot a { color: var(--jade); font-weight: 600; text-decoration: none; }

    .foot a:hover { text-decoration: underline; }

    @media (max-width: 900px) {
        .split { grid-template-columns: 1fr; }
        .visual { min-height: 210px; padding: 28px; align-items: flex-end; }
        .visual-body h2 { font-size: 24px; }
        .visual-body p { display: none; }
        .panel { padding: 34px 22px 46px; }
    }

    @media (max-width: 420px) {
        .row { grid-template-columns: 1fr; gap: 0; }
    }

</style>
