(() => {
 const toggle=document.getElementById('themeToggle');
 if(toggle){if(localStorage.getItem('meteoclima-theme')==='dark')document.body.classList.add('dark');
 toggle.addEventListener('click',()=>{document.body.classList.toggle('dark');localStorage.setItem('meteoclima-theme',document.body.classList.contains('dark')?'dark':'light');});}
 const node=document.getElementById('chartData'),canvas=document.getElementById('weatherChart');
 if(node&&canvas){const data=JSON.parse(node.textContent||'[]');const ctx=canvas.getContext('2d');const dpr=window.devicePixelRatio||1;const w=canvas.clientWidth,h=canvas.clientHeight;canvas.width=w*dpr;canvas.height=h*dpr;ctx.scale(dpr,dpr);
  if(data.length){const vals=data.map(x=>Number(x.temperature));const min=Math.min(...vals)-2,max=Math.max(...vals)+2;const pad=20;ctx.strokeStyle='#2e70e9';ctx.lineWidth=2.5;ctx.beginPath();vals.forEach((v,i)=>{const x=pad+i*(w-pad*2)/Math.max(1,vals.length-1);const y=h-pad-(v-min)/(max-min||1)*(h-pad*2);i?ctx.lineTo(x,y):ctx.moveTo(x,y);});ctx.stroke();ctx.fillStyle='#2e70e9';vals.forEach((v,i)=>{const x=pad+i*(w-pad*2)/Math.max(1,vals.length-1);const y=h-pad-(v-min)/(max-min||1)*(h-pad*2);ctx.beginPath();ctx.arc(x,y,3,0,Math.PI*2);ctx.fill();});}
 }
})();
