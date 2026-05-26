(() => {
  const canvas = document.getElementById('liquid-glass-canvas');
  const status = document.querySelector('.system-status span');
  if (!canvas) return;

  const gl = canvas.getContext('webgl', { alpha: true, antialias: true, premultipliedAlpha: false });
  if (!gl) {
    if (status) status.textContent = 'WEBGL1 OFFLINE';
    return;
  }

  const bootLines = ['BOOTSTRAP NEURAL GLASS OS', 'HUD LINKED', 'LIQUID GLASS ACTIVE'];
  let bootIdx = 0;
  setInterval(() => { if (status) status.textContent = bootLines[(bootIdx++) % bootLines.length]; }, 2400);

  const quad = gl.createBuffer();
  gl.bindBuffer(gl.ARRAY_BUFFER, quad);
  gl.bufferData(gl.ARRAY_BUFFER, new Float32Array([-1,-1,1,-1,-1,1,1,1]), gl.STATIC_DRAW);

  function compile(type, src) {
    const s = gl.createShader(type); gl.shaderSource(s, src); gl.compileShader(s);
    if (!gl.getShaderParameter(s, gl.COMPILE_STATUS)) throw new Error(gl.getShaderInfoLog(s));
    return s;
  }
  function program(vs, fs) {
    const p = gl.createProgram();
    gl.attachShader(p, compile(gl.VERTEX_SHADER, vs)); gl.attachShader(p, compile(gl.FRAGMENT_SHADER, fs));
    gl.linkProgram(p); if (!gl.getProgramParameter(p, gl.LINK_STATUS)) throw new Error(gl.getProgramInfoLog(p));
    return p;
  }

  const vs = `attribute vec2 p; varying vec2 uv; void main(){ uv = p*0.5+0.5; gl_Position = vec4(p,0.,1.);} `;
  const simFs = `precision mediump float; varying vec2 uv; uniform sampler2D prev; uniform vec2 texel; uniform vec2 pointer; uniform vec2 pprev; uniform float aspect; uniform float down;
float capsule(vec2 p, vec2 a, vec2 b, float r){ vec2 pa=p-a, ba=b-a; float h=clamp(dot(pa,ba)/dot(ba,ba),0.,1.); return length(pa-ba*h)-r; }
void main(){
  vec4 c = texture2D(prev, uv);
  float h = c.r; float v = c.g;
  vec2 t = texel;
  float n0 = texture2D(prev, uv + vec2( t.x,0.)).r;
  float n1 = texture2D(prev, uv + vec2(-t.x,0.)).r;
  float n2 = texture2D(prev, uv + vec2(0., t.y)).r;
  float n3 = texture2D(prev, uv + vec2(0.,-t.y)).r;
  float n4 = texture2D(prev, uv + vec2( t.x, t.y)).r;
  float n5 = texture2D(prev, uv + vec2(-t.x, t.y)).r;
  float n6 = texture2D(prev, uv + vec2( t.x,-t.y)).r;
  float n7 = texture2D(prev, uv + vec2(-t.x,-t.y)).r;
  float lap = ((n0+n1+n2+n3)*0.8 + (n4+n5+n6+n7)*0.45 - h*5.0);
  float damp = mix(0.979,0.994,smoothstep(0.01,0.16,abs(h)));
  v = (v + lap*0.52) * damp;
  h = h + v;
  vec2 puv = uv; puv.x *= aspect;
  vec2 a = pointer; a.x *= aspect; vec2 b = pprev; b.x *= aspect;
  float d = capsule(puv,a,b,0.025);
  h += exp(-d*70.0) * down * 0.09;
  gl_FragColor = vec4(h,v,0.,1.);
}`;

  const renderFs = `precision mediump float; varying vec2 uv; uniform sampler2D state; uniform vec2 texel; uniform float time;
void main(){
  float h = texture2D(state, uv).r;
  float hx = texture2D(state, uv+vec2(texel.x,0.)).r - texture2D(state, uv-vec2(texel.x,0.)).r;
  float hy = texture2D(state, uv+vec2(0.,texel.y)).r - texture2D(state, uv-vec2(0.,texel.y)).r;
  vec2 grad = vec2(hx,hy);
  float lap = texture2D(state, uv+vec2(texel.x,0.)).r+texture2D(state, uv-vec2(texel.x,0.)).r+texture2D(state, uv+vec2(0.,texel.y)).r+texture2D(state, uv-vec2(0.,texel.y)).r-4.0*h;
  vec2 distort = grad*0.16;
  vec2 p = uv + distort;
  vec3 base = vec3(0.03,0.05,0.08);
  vec3 neonA = vec3(0.0,0.94,1.0);
  vec3 neonB = vec3(0.99,0.93,0.08);
  float scan = sin((p.y+time*0.04)*900.0)*0.02;
  float fresnel = pow(1.0-max(0.0,1.0-abs(h)*7.0),5.0);
  vec3 chroma = vec3(
    smoothstep(0.2,1.0,sin((p.x+distort.x*1.2)*8.0)*0.5+0.5),
    smoothstep(0.2,1.0,sin((p.x+distort.x*0.8)*8.0+1.4)*0.5+0.5),
    smoothstep(0.2,1.0,sin((p.x+distort.x*1.5)*8.0+2.1)*0.5+0.5)
  );
  float depthHeat = smoothstep(0.0,0.22,h) - smoothstep(-0.22,0.0,h);
  vec3 waveShade = mix(vec3(0.05,0.10,0.16), vec3(0.18,0.16,0.05), depthHeat*0.5+0.5);
  float sharp = pow(max(0.0,1.0-length(grad)*22.0),64.0);
  float broad = pow(max(0.0,1.0-length(grad)*8.0),8.0);
  vec3 col = base + neonA*(0.16+broad*0.24) + neonB*(sharp*0.45) + waveShade*0.6;
  col += chroma*0.05 + fresnel*0.22 + lap*0.09 + scan;
  gl_FragColor = vec4(col,0.55);
}`;

  const simProg = program(vs.replace('p','p'), simFs);
  const renProg = program(vs.replace('p','p'), renderFs);

  function target(w, h) {
    const tex = gl.createTexture(); gl.bindTexture(gl.TEXTURE_2D, tex);
    gl.texParameteri(gl.TEXTURE_2D, gl.TEXTURE_MIN_FILTER, gl.LINEAR);
    gl.texParameteri(gl.TEXTURE_2D, gl.TEXTURE_MAG_FILTER, gl.LINEAR);
    gl.texParameteri(gl.TEXTURE_2D, gl.TEXTURE_WRAP_S, gl.CLAMP_TO_EDGE);
    gl.texParameteri(gl.TEXTURE_2D, gl.TEXTURE_WRAP_T, gl.CLAMP_TO_EDGE);
    gl.texImage2D(gl.TEXTURE_2D,0,gl.RGBA,w,h,0,gl.RGBA,gl.UNSIGNED_BYTE,null);
    const fbo = gl.createFramebuffer(); gl.bindFramebuffer(gl.FRAMEBUFFER,fbo);
    gl.framebufferTexture2D(gl.FRAMEBUFFER,gl.COLOR_ATTACHMENT0,gl.TEXTURE_2D,tex,0);
    return { tex, fbo, w, h };
  }

  let a,b;
  function resize(){
    const dpr = Math.min(window.devicePixelRatio || 1, 2);
    const w = Math.floor(innerWidth*dpr), h = Math.floor(innerHeight*dpr);
    canvas.width = w; canvas.height = h; canvas.style.width = innerWidth+'px'; canvas.style.height = innerHeight+'px';
    gl.viewport(0,0,w,h);
    const rw = Math.max(256, Math.floor(w*0.4)); const rh = Math.max(128, Math.floor(h*0.4));
    a = target(rw,rh); b = target(rw,rh);
  }
  resize(); addEventListener('resize', resize);

  let pointer=[0.5,0.5], prev=[0.5,0.5], down=0;
  const updatePointer=(e)=>{ const t=e.touches?e.touches[0]:e; prev=pointer.slice(); pointer=[t.clientX/innerWidth,1-t.clientY/innerHeight]; };
  addEventListener('mousemove', updatePointer); addEventListener('touchmove', updatePointer,{passive:true});
  addEventListener('mousedown',()=>down=1); addEventListener('mouseup',()=>down=0); addEventListener('touchstart',()=>down=1,{passive:true}); addEventListener('touchend',()=>down=0,{passive:true});

  const drawQuad=(prog)=>{ gl.useProgram(prog); const loc = gl.getAttribLocation(prog,'p'); gl.bindBuffer(gl.ARRAY_BUFFER,quad); gl.enableVertexAttribArray(loc); gl.vertexAttribPointer(loc,2,gl.FLOAT,false,0,0); gl.drawArrays(gl.TRIANGLE_STRIP,0,4); };

  function frame(t){
    gl.bindFramebuffer(gl.FRAMEBUFFER,b.fbo);
    gl.activeTexture(gl.TEXTURE0); gl.bindTexture(gl.TEXTURE_2D,a.tex);
    gl.useProgram(simProg);
    gl.uniform1i(gl.getUniformLocation(simProg,'prev'),0);
    gl.uniform2f(gl.getUniformLocation(simProg,'texel'),1/a.w,1/a.h);
    gl.uniform2f(gl.getUniformLocation(simProg,'pointer'),pointer[0],pointer[1]);
    gl.uniform2f(gl.getUniformLocation(simProg,'pprev'),prev[0],prev[1]);
    gl.uniform1f(gl.getUniformLocation(simProg,'aspect'),a.w/a.h);
    gl.uniform1f(gl.getUniformLocation(simProg,'down'),down);
    drawQuad(simProg);

    gl.bindFramebuffer(gl.FRAMEBUFFER,null);
    gl.activeTexture(gl.TEXTURE0); gl.bindTexture(gl.TEXTURE_2D,b.tex);
    gl.useProgram(renProg);
    gl.uniform1i(gl.getUniformLocation(renProg,'state'),0);
    gl.uniform2f(gl.getUniformLocation(renProg,'texel'),1/b.w,1/b.h);
    gl.uniform1f(gl.getUniformLocation(renProg,'time'),t*0.001);
    drawQuad(renProg);

    const tmp=a;a=b;b=tmp;
    requestAnimationFrame(frame);
  }
  requestAnimationFrame(frame);
})();
