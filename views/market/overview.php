
  <style>
    :root{
      --bg:#0f1724; --card:#0b1220; --muted:#9aa4b2; --accent:#7dd3fc; --good:#16a34a; --bad:#ef4444; --warn:#f59e0b;
      --glass: rgba(255,255,255,0.03);
      font-family: Inter, ui-sans-serif, system-ui, -apple-system, "Segoe UI", Roboto, "Helvetica Neue", Arial;
    }
    body.light{
      --bg:#f9fafb; --card:#ffffff; --muted:#374151; --accent:#2563eb; --good:#16a34a; --bad:#dc2626; --warn:#d97706;
      color:#111827;
      background:linear-gradient(180deg,#f3f4f6 0%, #e5e7eb 60%);
    }
    html,body{height:100%;margin:0;background:linear-gradient(180deg,#071025 0%, #081226 60%);color:#e6eef8;transition:background-color 0.4s ease,color 0.4s ease}
    .container{max-width:1200px;margin:28px auto;padding:20px}
    header{display:flex;align-items:center;justify-content:space-between;gap:12px}
    h1{margin:0;font-size:20px}
    .subtitle{color:var(--muted);font-size:13px}

    .top-row{display:flex;gap:12px;margin-top:14px;align-items:flex-start}
    .panel{background:var(--card);border-radius:12px;padding:14px;box-shadow:0 6px 24px rgba(2,6,23,0.6);transition:background-color 0.35s ease,color 0.35s ease,box-shadow 0.35s ease}
    .left{flex:1;min-width:520px}
    .right{width:360px}

    .section{margin-bottom:12px;border-radius:10px;padding:12px;background:linear-gradient(180deg,rgba(255,255,255,0.02),transparent);transition:background-color 0.35s ease,color 0.35s ease,border-color 0.35s ease}
    .section h2{margin:0;font-size:15px}
    .row{display:flex;align-items:center;gap:10px;margin-top:10px}
    label.option{display:flex;align-items:center;gap:10px;width:100%}
    .option .text{flex:1}
    .radio-group{display:flex;gap:6px}
    .radio-group button{padding:6px 8px;border-radius:8px;border:1px solid rgba(255,255,255,0.04);background:transparent;color:var(--muted);cursor:pointer}
    .radio-group button.active{background:var(--glass);color:var(--accent);border-color:rgba(125,211,252,0.12)}

    .weights{display:flex;flex-direction:column;gap:10px}
    .weight-row{display:flex;justify-content:space-between;align-items:center;gap:10px}
    input[type=range]{width:100%}

    .final-card{position:sticky;top:24px}
    .score{font-size:32px;font-weight:700}
    .bar-wrap{height:14px;background:rgba(255,255,255,0.04);border-radius:14px;margin-top:10px;overflow:hidden}
    .bar{height:100%;width:50%;background:linear-gradient(90deg,var(--good),#60a5fa);transition:width 0.4s ease,background 0.4s ease}
    .legend{font-size:12px;color:var(--muted);margin-top:8px}

    .small{font-size:12px;color:var(--muted)}
    .sectors-grid{display:grid;grid-template-columns:repeat(2,1fr);gap:6px;margin-top:8px}
    .sector{padding:8px;border-radius:8px;border:1px dashed rgba(255,255,255,0.03);cursor:pointer;text-align:center;font-size:13px;transition:background-color 0.25s ease,border-color 0.25s ease,color 0.25s ease}
    .sector.selected-top{background:rgba(99,102,241,0.08);border-style:solid}
    .sector.selected-bottom{background:rgba(239,68,68,0.06);border-style:solid}

    .controls{display:flex;gap:8px;margin-top:12px}
    button.btn{padding:8px 10px;border-radius:8px;border:0;cursor:pointer}
    button.primary{background:var(--accent);color:#fff}
    button.ghost{background:transparent;border:1px solid rgba(255,255,255,0.04);color:var(--muted)}

    footer{margin-top:18px;font-size:13px;color:var(--muted)}

    @media (max-width:980px){
      .top-row{flex-direction:column}
      .left{min-width:unset}
      .right{width:100%}
    }
  </style>
  <div class="container">
    <header>
      <div>
        <h1>Market Overview — Scoring Dashboard</h1>
        <div class="subtitle">Fill each component (Bullish / Neutral / Bearish) — final bias updates automatically.</div>
      </div>
      <div style="display:flex;align-items:center;gap:12px">
        <div class="small">Swing trader edition • Interactive scoring</div>
        <button id="toggle-theme" class="btn ghost" aria-label="Toggle theme">🌙</button>
      </div>
    </header>

    <div class="top-row">
      <div class="panel left">

        <!-- Section: Index Trends -->
        <div class="section" id="index-section">
          <h2>1️⃣ Index Trends</h2>
          <div class="small">(Nifty, BankNifty, Midcap, Smallcap, India VIX)</div>

          <div class="row">
            <label class="option"><div class="text">Nifty 50</div>
              <div class="radio-group" data-name="nifty">
                <button data-val="1">Bullish</button>
                <button data-val="0">Neutral</button>
                <button data-val="-1">Bearish</button>
              </div>
            </label>
          </div>

          <div class="row">
            <label class="option"><div class="text">Bank Nifty</div>
              <div class="radio-group" data-name="banknifty">
                <button data-val="1">Bullish</button>
                <button data-val="0">Neutral</button>
                <button data-val="-1">Bearish</button>
              </div>
            </label>
          </div>

          <div class="row">
            <label class="option"><div class="text">Midcap 100</div>
              <div class="radio-group" data-name="midcap">
                <button data-val="1">Bullish</button>
                <button data-val="0">Neutral</button>
                <button data-val="-1">Bearish</button>
              </div>
            </label>
          </div>

          <div class="row">
            <label class="option"><div class="text">Smallcap 100/250</div>
              <div class="radio-group" data-name="smallcap">
                <button data-val="1">Bullish</button>
                <button data-val="0">Neutral</button>
                <button data-val="-1">Bearish</button>
              </div>
            </label>
          </div>

          <div class="row">
            <label class="option"><div class="text">India VIX <span class="small">(Low/falling = Bullish)</span></div>
              <div class="radio-group" data-name="vix">
                <button data-val="1">Low / Falling</button>
                <button data-val="0">Neutral</button>
                <button data-val="-1">High / Rising</button>
              </div>
            </label>
          </div>
        </div>

        <!-- Section: Global Markets -->
        <div class="section" id="global-section">
          <h2>2️⃣ Global Markets Snapshot</h2>
          <div class="small">(Dow, S&P, Nasdaq, Nikkei, Hang Seng, SGX Nifty)</div>

          <div class="row"><label class="option"><div class="text">Dow Jones</div><div class="radio-group" data-name="dow"><button data-val="1">Bullish</button><button data-val="0">Neutral</button><button data-val="-1">Bearish</button></div></label></div>
          <div class="row"><label class="option"><div class="text">S&P 500</div><div class="radio-group" data-name="sp"><button data-val="1">Bullish</button><button data-val="0">Neutral</button><button data-val="-1">Bearish</button></div></label></div>
          <div class="row"><label class="option"><div class="text">Nasdaq</div><div class="radio-group" data-name="nasdaq"><button data-val="1">Bullish</button><button data-val="0">Neutral</button><button data-val="-1">Bearish</button></div></label></div>
          <div class="row"><label class="option"><div class="text">Nikkei</div><div class="radio-group" data-name="nikkei"><button data-val="1">Bullish</button><button data-val="0">Neutral</button><button data-val="-1">Bearish</button></div></label></div>
          <div class="row"><label class="option"><div class="text">Hang Seng</div><div class="radio-group" data-name="hangseng"><button data-val="1">Bullish</button><button data-val="0">Neutral</button><button data-val="-1">Bearish</button></div></label></div>
          <div class="row"><label class="option"><div class="text">SGX Nifty (pre-open)</div><div class="radio-group" data-name="sgx"><button data-val="1">Gap Up</button><button data-val="0">Flat</button><button data-val="-1">Gap Down</button></div></label></div>
        </div>

        <!-- Section: Sector Rotation -->
        <div class="section" id="sector-section">
          <h2>3️⃣ Sector Rotation</h2>
          <div class="small">Mark Top 3 sectors and Bottom 3 sectors (click up to 3 in each).
          <div style="margin-top:8px;font-size:12px;color:var(--muted)">Cyclicals: Bank, Auto, IT, Infra, Metals, Energy, Oil & Gas, Realty, Private Bank, PSU Bank, Consumer Durables. Defensives: FMCG, Pharma, Healthcare.</div></div>

          <div style="display:flex;gap:12px;margin-top:10px">
            <div style="flex:1">
              <div class="small">Top 3</div>
              <div class="sectors-grid" id="top-grid"></div>
            </div>
            <div style="flex:1">
              <div class="small">Bottom 3</div>
              <div class="sectors-grid" id="bottom-grid"></div>
            </div>
          </div>
        </div>

        <!-- Section: Market Breadth -->
        <div class="section" id="breadth-section">
          <h2>4️⃣ Market Breadth</h2>
          <div class="small">(A/D Ratio, Up/Down Volume)</div>

          <div class="row"><label class="option"><div class="text">A/D Ratio</div><div class="radio-group" data-name="adr"><button data-val="1">Bullish</button><button data-val="0">Neutral</button><button data-val="-1">Bearish</button></div></label></div>
          <div class="row"><label class="option"><div class="text">Up Volume vs Down Volume</div><div class="radio-group" data-name="vol"><button data-val="1">Up Vol > Down Vol</button><button data-val="0">Neutral</button><button data-val="-1">Down Vol > Up Vol</button></div></label></div>
        </div>

        <!-- Section: FII / DII Flows -->
        <div class="section" id="flows-section">
          <h2>5️⃣ FII / DII Flows</h2>
          <div class="small">Weekly net flow tone</div>
          <div class="row"><label class="option"><div class="text">FII Net Flow</div><div class="radio-group" data-name="fii"><button data-val="1">Buying</button><button data-val="0">Flat</button><button data-val="-1">Selling</button></div></label></div>
          <div class="row"><label class="option"><div class="text">DII Net Flow</div><div class="radio-group" data-name="dii"><button data-val="1">Buying</button><button data-val="0">Flat</button><button data-val="-1">Selling</button></div></label></div>
        </div>

        <!-- Section: Macro Events -->
        <div class="section" id="macro-section">
          <h2>6️⃣ Macro Events</h2>
          <div class="small">RBI / Fed / Inflation / GDP / Earnings / China PMI</div>

          <div class="row"><label class="option"><div class="text">RBI Policy</div><div class="radio-group" data-name="rbi"><button data-val="1">Dovish</button><button data-val="0">Neutral</button><button data-val="-1">Hawkish</button></div></label></div>
          <div class="row"><label class="option"><div class="text">US Fed</div><div class="radio-group" data-name="fed"><button data-val="1">Dovish</button><button data-val="0">Neutral</button><button data-val="-1">Hawkish</button></div></label></div>
          <div class="row"><label class="option"><div class="text">India Inflation (CPI)</div><div class="radio-group" data-name="inflation"><button data-val="1">Falling / Cooling</button><button data-val="0">Stable</button><button data-val="-1">Rising</button></div></label></div>
          <div class="row"><label class="option"><div class="text">India GDP</div><div class="radio-group" data-name="gdp"><button data-val="1">Strong</button><button data-val="0">Neutral</button><button data-val="-1">Weak</button></div></label></div>
          <div class="row"><label class="option"><div class="text">Corporate Earnings (Quarter)</div><div class="radio-group" data-name="earnings"><button data-val="1">Mostly Beats</button><button data-val="0">Mixed</button><button data-val="-1">Mostly Misses</button></div></label></div>
          <div class="row"><label class="option"><div class="text">China PMI / GDP</div><div class="radio-group" data-name="china"><button data-val="1">Strong</button><button data-val="0">Neutral</button><button data-val="-1">Weak</button></div></label></div>
        </div>

        <!-- Section: Top 10 News (India) -->
        <div class="section" id="news-india">
          <h2>7️⃣ Top 10 News — Indian Market</h2>
          <ul style="margin:8px 0 0 18px;color:var(--muted);font-size:13px;line-height:1.6">
            <li>Demo headline 1 (India)</li>
            <li>Demo headline 2 (India)</li>
            <li>Demo headline 3 (India)</li>
            <li>Demo headline 4 (India)</li>
            <li>Demo headline 5 (India)</li>
            <li>Demo headline 6 (India)</li>
            <li>Demo headline 7 (India)</li>
            <li>Demo headline 8 (India)</li>
            <li>Demo headline 9 (India)</li>
            <li>Demo headline 10 (India)</li>
          </ul>
        </div>

        <!-- Section: Top 10 News (Global) -->
        <div class="section" id="news-global">
          <h2>8️⃣ Top 10 News — Global Market</h2>
          <ul style="margin:8px 0 0 18px;color:var(--muted);font-size:13px;line-height:1.6">
            <li>Demo headline 1 (Global)</li>
            <li>Demo headline 2 (Global)</li>
            <li>Demo headline 3 (Global)</li>
            <li>Demo headline 4 (Global)</li>
            <li>Demo headline 5 (Global)</li>
            <li>Demo headline 6 (Global)</li>
            <li>Demo headline 7 (Global)</li>
            <li>Demo headline 8 (Global)</li>
            <li>Demo headline 9 (Global)</li>
            <li>Demo headline 10 (Global)</li>
          </ul>
        </div>

      </div>

      <div class="panel right final-card">
        <div style="display:flex;justify-content:space-between;align-items:center">
          <div>
            <div class="small">Section weights (adjust to your preference)</div>
            <div class="weights" style="margin-top:6px">
              <div class="weight-row"><div class="small">1️⃣ Index Trends</div><input type="range" id="w-index" min="0" max="50" value="30"><div id="w-index-val">30</div></div>
              <div class="weight-row"><div class="small">2️⃣ Global</div><input type="range" id="w-global" min="0" max="40" value="20"><div id="w-global-val">20</div></div>
              <div class="weight-row"><div class="small">3️⃣ Sector</div><input type="range" id="w-sector" min="0" max="30" value="15"><div id="w-sector-val">15</div></div>
              <div class="weight-row"><div class="small">4️⃣ Market Breadth</div><input type="range" id="w-breadth" min="0" max="30" value="10"><div id="w-breadth-val">10</div></div>
              <div class="weight-row"><div class="small">5️⃣ Flows</div><input type="range" id="w-flows" min="0" max="30" value="15"><div id="w-flows-val">15</div></div>
              <div class="weight-row"><div class="small">6️⃣ Macro</div><input type="range" id="w-macro" min="0" max="40" value="20"><div id="w-macro-val">20</div></div>
            </div>
          </div>
        </div>

        <hr style="border:none;border-top:1px solid rgba(255,255,255,0.03);margin:12px 0">

        <div>
          <div class="small">Final Score</div>
          <div style="display:flex;align-items:center;justify-content:space-between;gap:12px">
            <div class="score" id="final-score">0</div>
            <div style="text-align:right">
              <div id="final-bias" style="font-weight:700">Neutral</div>
              <div class="small" id="final-action">Make sure to combine sections — see recommended actions below.</div>
            </div>
          </div>

          <div class="bar-wrap" aria-hidden>
            <div class="bar" id="final-bar" style="width:50%"></div>
          </div>
          <div class="legend">Scale: -100 (Strong Bearish) → 0 (Neutral) → +100 (Strong Bullish)</div>

          <div style="margin-top:12px;font-size:13px;color:var(--muted)">Quick tips: adjust weights if you value macro or flows more. Click sectors for Top/Bottom selection.</div>

          <div class="controls">
            <button class="btn primary" id="btn-reset">Reset</button>
            <button class="btn ghost" id="btn-export">Export Snapshot (JSON)</button>
            <button class="btn ghost" id="btn-copy">Copy Snapshot</button>
          </div>

          <div style="margin-top:12px">
            <div style="font-weight:700">Interpretation</div>
            <ul style="margin:8px 0 0 18px;color:var(--muted);font-size:13px">
              <li><strong>&gt;=35</strong> Strong Bullish — Go Aggressive.</li>
              <li><strong>15–34</strong> Bullish — Selective/Increase small size.</li>
              <li><strong>-14 to 14</strong> Neutral / Mixed — Trade smaller, selective setups.</li>
              <li><strong>-34 to -15</strong> Bearish — Defensive, avoid new longs.</li>
              <li><strong>&lt;=-35</strong> Strong Bearish — Protect capital.</li>
            </ul>
          </div>

        </div>
      </div>
    </div>

    <footer>Want this turned into a React component, or a file for GitHub Pages / VS Code? Tell me which format you prefer.</footer>
  </div>

  <script>
    (function(){
      if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', init);
      } else {
        init();
      }

      function init(){
        // --- Sectors list ---
        const SECTORS = [
          'Bank','Financial Services','Auto','IT','FMCG','Pharma','Healthcare','Realty','Metal','Energy','Oil & Gas','Consumer Durables','Media','Infra','PSU Bank','Private Bank'
        ];
        const CYCLICAL = new Set(['Bank','Financial Services','Auto','IT','Realty','Metal','Energy','Oil & Gas','Infra','Private Bank','PSU Bank','Consumer Durables']);
        const DEFENSIVE = new Set(['FMCG','Pharma','Healthcare']);

        // build sector grids
        const topGrid = document.getElementById('top-grid');
        const bottomGrid = document.getElementById('bottom-grid');
        SECTORS.forEach(s => {
          const t = document.createElement('div'); t.className='sector'; t.textContent=s; t.dataset.sector=s; t.addEventListener('click',()=>toggleSector(t,'top'));
          topGrid.appendChild(t);
          const b = document.createElement('div'); b.className='sector'; b.textContent=s; b.dataset.sector=s; b.addEventListener('click',()=>toggleSector(b,'bottom'));
          bottomGrid.appendChild(b);
        });

        function toggleSector(el, which){
          const grid = which==='top' ? topGrid : bottomGrid;
          const selected = Array.from(grid.querySelectorAll('.sector.selected-'+which));
          const isSelected = el.classList.contains('selected-'+which);
          if(!isSelected && selected.length>=3){
            flashMsg(grid, 'Maximum 3 selections');
            return;
          }
          el.classList.toggle('selected-'+which);
          recalc();
        }

        function flashMsg(container, text){
          const tmp = document.createElement('div'); tmp.textContent=text; tmp.style.cssText='position:absolute;background:rgba(0,0,0,0.6);padding:6px;border-radius:6px;font-size:12px;color:#fff';
          container.style.position='relative'; container.appendChild(tmp);
          setTimeout(()=>{ tmp.remove(); container.style.position=''; },1100);
        }

        // handle radio groups (delegated)
        document.querySelectorAll('.radio-group').forEach(group=>{
          group.addEventListener('click', e=>{
            const btn = e.target.closest('button'); if(!btn) return;
            group.querySelectorAll('button').forEach(b=>b.classList.remove('active'));
            btn.classList.add('active');
            recalc();
          });
        });

        // weights controls
        const wIndex = document.getElementById('w-index');
        const wGlobal = document.getElementById('w-global');
        const wSector = document.getElementById('w-sector');
        const wBreadth = document.getElementById('w-breadth');
        const wFlows = document.getElementById('w-flows');
        const wMacro = document.getElementById('w-macro');

        const wIndexVal = document.getElementById('w-index-val');
        const wGlobalVal = document.getElementById('w-global-val');
        const wSectorVal = document.getElementById('w-sector-val');
        const wBreadthVal = document.getElementById('w-breadth-val');
        const wFlowsVal = document.getElementById('w-flows-val');
        const wMacroVal = document.getElementById('w-macro-val');

        [wIndex,wGlobal,wSector,wBreadth,wFlows,wMacro].forEach(inp=>{
          if(!inp) return;
          inp.addEventListener('input',()=>{ updateWeightLabels(); recalc(); });
        });

        function updateWeightLabels(){
          if(wIndexVal) wIndexVal.textContent = wIndex ? wIndex.value : '0';
          if(wGlobalVal) wGlobalVal.textContent = wGlobal ? wGlobal.value : '0';
          if(wSectorVal) wSectorVal.textContent = wSector ? wSector.value : '0';
          if(wBreadthVal) wBreadthVal.textContent = wBreadth ? wBreadth.value : '0';
          if(wFlowsVal) wFlowsVal.textContent = wFlows ? wFlows.value : '0';
          if(wMacroVal) wMacroVal.textContent = wMacro ? wMacro.value : '0';
        }
        updateWeightLabels();

        // theme toggle with localStorage + dynamic icon
        const toggleBtn = document.getElementById('toggle-theme');
        if(toggleBtn){
          const savedTheme = localStorage.getItem('theme');
          if(savedTheme === 'light'){
            document.body.classList.add('light');
            toggleBtn.textContent = '☀️';
          } else {
            toggleBtn.textContent = '🌙';
          }

          toggleBtn.addEventListener('click',()=>{
            document.body.classList.toggle('light');
            if(document.body.classList.contains('light')){
              localStorage.setItem('theme','light');
              toggleBtn.textContent = '☀️';
            } else {
              localStorage.setItem('theme','dark');
              toggleBtn.textContent = '🌙';
            }
          });
        }

        // get radio value helper
        function getRadioVal(name){
          const group = document.querySelector(`.radio-group[data-name="${name}"]`);
          if(!group) return 0;
          const active = group.querySelector('button.active');
          if(!active) return 0;
          return Number(active.dataset.val || 0);
        }

        function calcSectionIndex(){
          const comps = ['nifty','banknifty','midcap','smallcap','vix'];
          let sum=0, count=0;
          comps.forEach(c=>{ sum+=getRadioVal(c); count++; });
          if(count===0) return 0;
          return (sum/count)*100; // -100..100
        }

        function calcSectionGlobal(){
          const comps = ['dow','sp','nasdaq','nikkei','hangseng','sgx'];
          let sum=0,count=0; comps.forEach(c=>{ sum+=getRadioVal(c); count++; });
          if(count===0) return 0;
          return (sum/count)*100;
        }

        function calcSectionSector(){
          const topSel = Array.from(topGrid.querySelectorAll('.sector.selected-top')).map(e=>e.dataset.sector);
          const botSel = Array.from(bottomGrid.querySelectorAll('.sector.selected-bottom')).map(e=>e.dataset.sector);
          const totalSel = topSel.length + botSel.length;
          if(totalSel===0) return 0;
          let score=0;
          topSel.forEach(s=>{ if(CYCLICAL.has(s)) score+=1; else if(DEFENSIVE.has(s)) score-=1; });
          botSel.forEach(s=>{ if(DEFENSIVE.has(s)) score+=1; else if(CYCLICAL.has(s)) score-=1; });
          const normalized = score / totalSel; // in [-1,1]
          return normalized*100;
        }

        function calcSectionFlows(){
          const fii = getRadioVal('fii'); const dii = getRadioVal('dii');
          return ((fii + dii)/2)*100;
        }

        function calcSectionMacro(){
          const comps = ['rbi','fed','inflation','gdp','earnings','china'];
          let sum=0,count=0; comps.forEach(c=>{ sum+=getRadioVal(c); count++; });
          if(count===0) return 0;
          return (sum/count)*100;
        }

        function calcSectionBreadth(){
          const comps = ['adr','vol'];
          let sum=0,count=0; comps.forEach(c=>{ sum+=getRadioVal(c); count++; });
          if(count===0) return 0;
          return (sum/count)*100;
        }

        function recalc(){
          const indexScore = calcSectionIndex();
          const globalScore = calcSectionGlobal();
          const sectorScore = calcSectionSector();
          const flowsScore = calcSectionFlows();
          const macroScore = calcSectionMacro();
          const breadthScore = calcSectionBreadth();

          const weights = {
            index: Number(wIndex ? wIndex.value : 0),
            global: Number(wGlobal ? wGlobal.value : 0),
            sector: Number(wSector ? wSector.value : 0),
            breadth: Number(wBreadth ? wBreadth.value : 0),
            flows: Number(wFlows ? wFlows.value : 0),
            macro: Number(wMacro ? wMacro.value : 0)
          };

          const totalW = Object.values(weights).reduce((a,b)=>a+b,0) || 1;

          const combined = (indexScore*weights.index + globalScore*weights.global + sectorScore*weights.sector + breadthScore*weights.breadth + flowsScore*weights.flows + macroScore*weights.macro) / totalW;

          updateFinal(combined, {indexScore,globalScore,sectorScore,breadthScore,flowsScore,macroScore});
        }

        function updateFinal(value, breakdown){
          const scoreEl = document.getElementById('final-score');
          const biasEl = document.getElementById('final-bias');
          const actionEl = document.getElementById('final-action');
          const bar = document.getElementById('final-bar');
          const v = Math.round(value);
          scoreEl.textContent = (v>0?'+':'')+v;

          const percent = (v + 100)/2; // 0..100
          bar.style.width = Math.max(0, Math.min(100, percent)) + '%';

          if(v >= 35){ biasEl.textContent='Strong Bullish — Go Aggressive'; biasEl.style.color='var(--good)'; actionEl.textContent='Increase position size, trade multiple breakouts, hold winners longer.'; }
          else if(v >= 15){ biasEl.textContent='Bullish — Selective'; biasEl.style.color='#84cc16'; actionEl.textContent='Trade the best setups; increase size modestly on high-conviction trades.'; }
          else if(v > -15 && v < 15){ biasEl.textContent='Neutral / Mixed'; biasEl.style.color='var(--muted)'; actionEl.textContent='Trade smaller size; prefer defensive stops and highest-probability setups.'; }
          else if(v <= -15 && v > -35){ biasEl.textContent='Bearish — Defensive'; biasEl.style.color='var(--warn)'; actionEl.textContent='Protect capital: avoid new longs, tighten stops, reduce exposure.'; }
          else { biasEl.textContent='Strong Bearish — Very Defensive'; biasEl.style.color='var(--bad)'; actionEl.textContent='Avoid new longs; consider hedges or wait for confirmation of base building.'; }

          if(v>=0){ bar.style.background = 'linear-gradient(90deg,var(--good), #60a5fa)'; }
          else { bar.style.background = 'linear-gradient(90deg,#f97316,var(--bad))'; }

          bar.dataset.breakdown = JSON.stringify(breakdown);
        }

        // Reset functionality
        const btnReset = document.getElementById('btn-reset');
        if(btnReset) btnReset.addEventListener('click', ()=>{
          document.querySelectorAll('.radio-group button').forEach(b=>b.classList.remove('active'));
          document.querySelectorAll('.sector').forEach(s=>{ s.classList.remove('selected-top'); s.classList.remove('selected-bottom'); });
          if(wIndex) wIndex.value=30; if(wGlobal) wGlobal.value=20; if(wSector) wSector.value=15; if(wBreadth) wBreadth.value=10; if(wFlows) wFlows.value=15; if(wMacro) wMacro.value=20;
          updateWeightLabels(); recalc();
        });

        // Export snapshot
        const btnExport = document.getElementById('btn-export');
        if(btnExport) btnExport.addEventListener('click', ()=>{
          const snapshot = makeSnapshot();
          const blob = new Blob([JSON.stringify(snapshot,null,2)], {type:'application/json'});
          const url = URL.createObjectURL(blob);
          const a = document.createElement('a'); a.href=url; a.download = 'market-overview-snapshot.json'; document.body.appendChild(a); a.click(); a.remove(); URL.revokeObjectURL(url);
        });

        const btnCopy = document.getElementById('btn-copy');
        if(btnCopy) btnCopy.addEventListener('click', async ()=>{
          const snapshot = makeSnapshot();
          try{ await navigator.clipboard.writeText(JSON.stringify(snapshot,null,2)); alert('Snapshot copied to clipboard'); }catch(e){ alert('Unable to copy — permission denied'); }
        });

        function makeSnapshot(){
          const snapshot = {
            taken_at: new Date().toISOString(),
            values: {},
            sectors: {top: Array.from(topGrid.querySelectorAll('.sector.selected-top')).map(e=>e.dataset.sector), bottom: Array.from(bottomGrid.querySelectorAll('.sector.selected-bottom')).map(e=>e.dataset.sector)},
            weights: {index: wIndex ? wIndex.value : '0', global: wGlobal ? wGlobal.value : '0', sector: wSector ? wSector.value : '0', breadth: wBreadth ? wBreadth.value : '0', flows: wFlows ? wFlows.value : '0', macro: wMacro ? wMacro.value : '0'},
            final: {score: document.getElementById('final-score').textContent, bias: document.getElementById('final-bias').textContent}
          };
          document.querySelectorAll('.radio-group').forEach(g=>{ const name = g.dataset.name; const active = g.querySelector('button.active'); snapshot.values[name] = active ? active.textContent : 'Neutral'; });
          return snapshot;
        }

        // initial recalc
        recalc();
      }
    })();
  </script>




