/**
 * Liquid chrome — one hidden WebGL canvas ray-marches every scene, then each
 * frame is copied into the visible <canvas data-chrome="…"> panels.
 *
 *   data-chrome  mark | blob | sphere | ring | wave | wave2 | web | app | host | morph
 *   data-tone    light (default) | cobalt | night | deep (dark metal, for text cut-outs on light)
 *   data-seed    any number: a different fold / phase of the same scene
 *   data-morph   0 → 2, for "morph": browser window → phone → server stack
 * Attributes may change at any time; the panel follows.
 *
 * Starts once the page has painted, never in a page that is only rendered ahead.
 * Stops when off screen or in a background tab. Draws one still frame when the
 * visitor prefers reduced motion or saves data. Touch screens get fewer pixels and
 * every second frame. On slow GPUs it lowers its own resolution, then
 * holds a still frame. Without WebGL it adds .ws-nogl to <html>.
 */
(function () {
	'use strict';

	var SCENES = { mark: 0, blob: 1, wave: 2, sphere: 3, ring: 4, wave2: 5, web: 6, app: 7, host: 8, morph: 6 };
	var TONES = { light: 0, cobalt: 1, night: 2, deep: 3 };

	var VERT = 'attribute vec2 p; void main(){ gl_Position = vec4(p, 0., 1.); }';

	var FRAG = [
		'precision highp float;',
		'uniform vec2 uRes; uniform float uTime; uniform int uScene; uniform int uTone; uniform float uSeed; uniform float uMorph; uniform vec2 uMouse;',
		'mat2 rot(float a){ float c=cos(a), s=sin(a); return mat2(c,-s,s,c); }',
		'float smin(float a, float b, float k){ float h=clamp(.5+.5*(b-a)/k,0.,1.); return mix(b,a,h)-k*h*(1.-h); }',
		'float seg(vec2 p, vec2 a, vec2 b){ vec2 q=p-a, d=b-a; return length(q-d*clamp(dot(q,d)/dot(d,d),0.,1.)); }',
		'float ripple(vec3 p, float t){ return sin(p.x*3.1+t)*sin(p.y*2.7-t*.8)*sin(p.z*2.9+t*.6); }',

		// The Wesponsive mark, traced from the logo file: frame, peak and two bars, cut from
		// one solid block. It is the brand: never bend, ripple or recolour it.
		'float sq(vec2 p, float b){ vec2 q=abs(p)-b; return length(max(q,0.))+min(max(q.x,q.y),0.); }',
		'float mark(vec3 p){',
		'  float a=p.x-p.y, b=-p.x-p.y;',
		'  float d=abs((.24-p.y-abs(p.x))*.7071-.099)-.099;',
		'  d=min(d,max(abs(a-.42)-.14,.28-b)*.7071);',
		'  d=min(d,max(abs(a-.97)-.14,.29-b)*.7071);',
		'  d=min(max(d,sq(p.xy,.9)),max(sq(p.xy,1.),-sq(p.xy,.8)));',
		'  vec2 w=vec2(d,abs(p.z)-.17)+.022;',
		'  return min(max(w.x,w.y),0.)+length(max(w,0.))-.022;',
		'}',
		// Polished cobalt: the front face is the brand blue, sides fall darker, edges catch a lighter blue.
		'vec3 cobalt(vec3 n, vec3 rd, vec3 p){',
		'  vec3 l=normalize(vec3(-.45,.75,.6)); float dif=max(dot(n,l),0.);',
		'  vec3 c=mix(vec3(0.,.07,.42),vec3(0.,.25,1.),smoothstep(0.,.62,dif));',
		'  float spec=pow(max(dot(reflect(rd,n),l),0.),24.);',
		'  float sheen=smoothstep(.55,0.,abs(p.x*.7+p.y*.7+sin(uTime*.4)*1.3))*max(n.z,0.);',
		'  return c+vec3(.22,.4,.9)*spec*.55+vec3(.05,.14,.28)*sheen;',
		'}',

		'float rr(vec2 p, vec2 b, float r){ vec2 q=abs(p)-b+r; return length(max(q,0.))+min(max(q.x,q.y),0.)-r; }',
		'float tube(vec2 p, float z, vec2 a, vec2 b, float r){ return length(vec2(seg(p,a,b),z))-r; }',
		'float ball(vec3 p, vec2 c, float r){ return length(p-vec3(c,0.))-r; }',
		// Service objects: a browser window, a phone, a server stack.
		'float web(vec3 p){',
		'  float d=length(vec2(rr(p.xy,vec2(1.08,.78),.16),p.z))-.075;',
		'  d=smin(d,tube(p.xy,p.z,vec2(-1.05,.42),vec2(1.05,.42),.04),.06);',
		'  d=min(d,min(ball(p,vec2(-.84,.6),.055),min(ball(p,vec2(-.68,.6),.055),ball(p,vec2(-.52,.6),.055))));',
		'  d=min(d,tube(p.xy,p.z,vec2(-.74,.12),vec2(.3,.12),.085));',
		'  d=min(d,tube(p.xy,p.z,vec2(-.76,-.14),vec2(-.05,-.14),.05));',
		'  return min(d,tube(p.xy,p.z,vec2(.38,-.44),vec2(.74,-.44),.11)); }',
		'float app(vec3 p){',
		'  float d=length(vec2(rr(p.xy,vec2(.56,1.06),.22),p.z))-.085;',
		'  d=min(d,tube(p.xy,p.z,vec2(-.12,.84),vec2(.12,.84),.045));',
		'  d=min(d,tube(p.xy,p.z,vec2(-.22,.46),vec2(.22,.46),.13));',
		'  d=min(d,tube(p.xy,p.z,vec2(-.28,.12),vec2(.28,.12),.055));',
		'  d=min(d,tube(p.xy,p.z,vec2(-.28,-.1),vec2(.1,-.1),.055));',
		'  return min(d,ball(p,vec2(0.,-.62),.13)); }',
		'float slab(vec3 p, float y){ vec3 q=abs(p-vec3(0.,y,0.))-vec3(.86,.15,.5)+.1; float d=length(max(q,0.))+min(max(q.x,max(q.y,q.z)),0.)-.12;',
		'  return smin(d,min(length(p-vec3(.62,y,.52))-.06,length(p-vec3(.4,y,.52))-.06),.02); }',
		'float host(vec3 p){ return smin(slab(p,.58),smin(slab(p,0.),slab(p,-.58),.1),.1); }',
		'float service(vec3 p, float t){',
		'  float m=clamp(uMorph,0.,2.), h=smoothstep(1.,2.,m); p*=1.08;',
		'  p.yz*=rot(mix(.1,-.42,h)-uMouse.y*.3+sin(t*.4)*.08); p.xz*=rot(mix(-.35,.55,h)+sin(t*.35)*.22+uMouse.x*.4);',
		'  float k=fract(m); float w=sin(k*3.1416);', // most liquid halfway between two shapes
		'  p+=(.012+.05*w)*vec3(sin(p.y*3.+t*1.2),cos(p.x*3.-t),sin(p.x*2.+p.y*2.+t));',
		'  float d; if(m<=0.) d=web(p); else if(m<1.) d=mix(web(p),app(p),k); else if(m==1.) d=app(p); else if(m<2.) d=mix(app(p),host(p),k); else d=host(p);',
		'  if(w>0.) d=mix(d,length(p*vec3(1.,.9,1.))-.82-.1*ripple(p*1.2,t*2.),smoothstep(0.,.75,w)*.94);', // each change passes through one smooth drop
		'  return d*mix(.92,.7,w); }',

		'float map(vec3 p){',
		'  float t=uTime+uSeed*3.7;',
		'  if(uScene>=6) return service(p,t);',
		'  if(uScene==0){ p*=1.12; p.xz*=rot(-.3+sin(t*.4)*.14+uMouse.x*.22); p.yz*=rot(.12-uMouse.y*.16); return mark(p)*.85; }',
		'  if(uScene==1){ p.xz*=rot(t*.35+uMouse.x); p.xy*=rot(p.z*1.1+t*.2); return (length(p*vec3(1.,.72,1.))-.82-.26*ripple(p,t*.9))*.55; }',
		'  if(uScene==3){ p.xy-=uMouse*vec2(.12,.12); float d=length(p)-.78-.012*ripple(p*3.,t);',
		'    for(int i=0;i<5;i++){ float a=float(i)*1.257+t*.4; vec3 c=vec3(cos(a),sin(a*1.3)*.8,sin(a))*(.98+.14*sin(t*.7+float(i)*2.)); d=smin(d,length(p-c)-.13-.03*float(i-i/2*2),.2); }',
		'    return d*.85; }',
		'  p.yz*=rot(.3+sin(t*.4)*.2-uMouse.y*.3); p.xz*=rot(sin(t*.3)*.45+uMouse.x*.4);', // always faces the viewer, so it reads as a ring
		'  float a=atan(p.y,p.x); vec2 q=vec2(length(p.xy)-.78,p.z); q*=rot(a*1.5+t*.5);',
		'  float d=smin(length(q-vec2(.13,0.)),length(q+vec2(.13,0.)),.08)-.18;',
		'  return smin(d,length(q)-.16,.12)*.55;',
		'}',

		// Studio lighting: white soft-boxes in a dark room with a cobalt floor and thin-film colour.
		'vec3 env(vec3 r){',
		'  float b=r.y*3.2+sin(r.x*2.6+r.z*1.7)*.9;',
		'  float s=smoothstep(.1,.75,sin(b*2.1));',
		'  vec3 c=mix(vec3(.015,.03,.13),vec3(.0,.21,.97),smoothstep(-.9,.5,sin(b+r.x*1.8)));',
		'  c=mix(c,uTone==3?vec3(.16,.36,1.):vec3(.93,.96,1.),s*.92);',
		'  c+=(uTone==3?.35:1.)*vec3(1.)*pow(max(dot(r,normalize(vec3(.5,.8,.45))),0.),40.);',
		'  return c;',
		'}',
		'vec3 film(float f){ return .5+.5*cos(6.2831*(f*1.15+vec3(.62,.72,.92))); }',
		'vec3 shade(vec3 n, vec3 rd){',
		'  vec3 r=reflect(rd,n); float fr=pow(1.-max(dot(n,-rd),0.),2.5);',
		'  vec3 c=env(r); c=mix(c,c*(.55+.9*film(fr+n.y*.3)),.42);',
		'  return c+fr*vec3(.35,.5,.95)*.55;',
		'}',

		// Folded sheets for the wave panels: a warped height field, no marching needed.
		'float fold(vec2 p, float t){',
		'  p+=.45*vec2(sin(p.y*1.6+t*.5),cos(p.x*1.3-t*.4)); p+=.25*vec2(sin(p.y*2.9-t*.3),cos(p.x*2.4+t*.35));',
		'  return sin(p.x*2.2+p.y*1.4+t*.4)*.5+sin(p.x*1.1-p.y*2.6)*.3;',
		'}',

		'void main(){',
		'  vec2 uv=(gl_FragCoord.xy*2.-uRes)/min(uRes.x,uRes.y); vec3 col;',
		'  if(uScene==2||uScene==5){',
		'    vec2 p=uv*(uScene==2?.75:.95)+uMouse*.25+(uScene==5?vec2(3.7,1.3):vec2(0.))+uSeed*vec2(2.3,1.7); float t=uTime*.9+uSeed*5.; vec2 e=vec2(.015,0.);',
		'    vec3 n=normalize(vec3(fold(p-e.xy,t)-fold(p+e.xy,t),fold(p-e.yx,t)-fold(p+e.yx,t),.03));',
		'    col=shade(n,normalize(vec3(uv*.25,-1.)));',
		'  } else {',
		'    vec3 ro=vec3(0.,0.,uScene==0?3.7:3.3), rd=normalize(vec3(uv,-2.6));',
		'    vec3 bg=uTone==2?vec3(.0304,.0529,.0992):(uTone==1||uScene==1)?mix(vec3(0.,.17,.86),vec3(0.,.27,1.),uv.y*.5+.5):mix(vec3(.80,.85,.96),vec3(.95,.97,1.),uv.y*.5+.5);',
		'    float d=0., h=1., near=9.;',
		'    float b=dot(ro,rd), q=b*b-dot(ro,ro)+3.1;', // skip rays that miss the object's bounding sphere
		'    if(q>0.) for(int i=0;i<64;i++){ if(i==0) d=max(0.,-b-sqrt(q)); h=map(ro+rd*d); near=min(near,h/max(d,.1)); if(h<.002||d>6.) break; d+=h; }',
		'    col=bg*(1.-.22*exp(-near*14.)*smoothstep(0.,1.4,q));',
		'    if(h<.01){ vec3 p=ro+rd*d; vec2 e=vec2(.003,-.003);',
		'      vec3 n=normalize(e.xyy*map(p+e.xyy)+e.yyx*map(p+e.yyx)+e.yxy*map(p+e.yxy)+e.xxx*map(p+e.xxx));',
		'      if(uScene==0) col=cobalt(n,rd,p); else col=mix(bg*.6,shade(n,rd),smoothstep(.02,.32,dot(n,-rd))); }', // soften the silhouette
		'  }',
		'  gl_FragColor=vec4(pow(clamp(col,0.,1.),vec3(.9)),1.);',
		'}'
	].join('\n');

	var panels = Array.prototype.slice.call(document.querySelectorAll('canvas[data-chrome]')).map(function (el) {
		return { el: el, ctx: el.getContext('2d'), visible: false, morph: null };
	});
	if (!panels.length || !window.IntersectionObserver) return;

	function ready() {
		if (window.requestIdleCallback) requestIdleCallback(start, { timeout: 600 }); else setTimeout(start, 100);
	}
	if (document.prerendering) document.addEventListener('prerenderingchange', ready, { once: true }); else ready();

	function start() {
		var src = document.createElement('canvas');
		var gl = src.getContext('webgl', { antialias: false, alpha: false, powerPreference: 'low-power' });
		if (!gl) { document.documentElement.classList.add('ws-nogl'); return; }

		function shader(type, code) {
			var s = gl.createShader(type);
			gl.shaderSource(s, code);
			gl.compileShader(s);
			return s;
		}
		var prog = gl.createProgram();
		gl.attachShader(prog, shader(gl.VERTEX_SHADER, VERT));
		gl.attachShader(prog, shader(gl.FRAGMENT_SHADER, FRAG));
		gl.linkProgram(prog);
		// Where the browser can, let it compile in the background instead of blocking the page.
		var parallel = gl.getExtension('KHR_parallel_shader_compile');
		(function wait() {
			if (parallel && !gl.isContextLost() && !gl.getProgramParameter(prog, parallel.COMPLETION_STATUS_KHR)) setTimeout(wait, 30); else run();
		})();

		function run() {
			if (!gl.getProgramParameter(prog, gl.LINK_STATUS)) {
				console.warn('chrome.js: shader failed to link', gl.getProgramInfoLog(prog));
				return;
			}
			gl.useProgram(prog);
			gl.bindBuffer(gl.ARRAY_BUFFER, gl.createBuffer());
			gl.bufferData(gl.ARRAY_BUFFER, new Float32Array([-1, -1, 3, -1, -1, 3]), gl.STATIC_DRAW);
			var loc = gl.getAttribLocation(prog, 'p');
			gl.enableVertexAttribArray(loc);
			gl.vertexAttribPointer(loc, 2, gl.FLOAT, false, 0, 0);
			var U = {};
			['uRes', 'uTime', 'uScene', 'uTone', 'uSeed', 'uMorph', 'uMouse'].forEach(function (n) { U[n] = gl.getUniformLocation(prog, n); });

			var still = window.matchMedia('(prefers-reduced-motion: reduce)');
			var saver = !!(navigator.connection && navigator.connection.saveData);
			var touch = window.matchMedia('(pointer: coarse)').matches, rest = false;
			var quality = touch ? 1.5 : Math.min(Math.max(window.devicePixelRatio || 1, 1.75), 2); // supersampled: the shader has no antialiasing
			var mouse = { x: 0, y: 0, tx: 0, ty: 0 };
			var raf = 0, frame = 0, last = 0, slow = 0, frozen = 0, lost = false, lead = null, turns = 2;
			var MAX_PIXELS = touch ? 500000 : 1100000; // per panel, so a full-bleed panel costs no more than a card

			/** True when only still frames are drawn. */
			function calm() { return still.matches || saver || frozen > 0; }

			function resize() {
				var w = 1, h = 1;
				lead = null;
				panels.forEach(function (p) {
					var cw = p.el.clientWidth, ch = p.el.clientHeight;
					var q = Math.min(quality, Math.sqrt(MAX_PIXELS / Math.max(1, cw * ch)));
					p.w = Math.max(1, Math.round(cw * q));
					p.h = Math.max(1, Math.round(ch * q));
					if (p.el.width !== p.w || p.el.height !== p.h) { p.el.width = p.w; p.el.height = p.h; }
					w = Math.max(w, p.w); h = Math.max(h, p.h);
				});
				src.width = w; src.height = h;
			}

			/** The largest visible panel runs every frame; the others take turns. */
			function pickLead() {
				lead = panels.reduce(function (a, p) { return p.visible && (!a || p.w * p.h > a.w * a.h) ? p : a; }, null);
				turns = panels.filter(function (p) { return p.visible; }).length > 5 ? 3 : 2;
			}

			function draw(p, t, now) {
				var data = p.el.dataset, fixed = { web: 0, app: 1, host: 2 }[data.chrome];
				var target = fixed === undefined ? parseFloat(data.morph) || 0 : fixed;
				p.morph = p.morph === null || calm() ? target : p.morph + (target - p.morph) * (touch ? 0.22 : 0.12);
				if (Math.abs(target - p.morph) < 0.002) p.morph = target;
				gl.viewport(0, 0, p.w, p.h);
				gl.uniform2f(U.uRes, p.w, p.h);
				gl.uniform1f(U.uTime, t);
				gl.uniform1i(U.uScene, SCENES[data.chrome] || 0);
				gl.uniform1i(U.uTone, TONES[data.tone] || 0);
				gl.uniform1f(U.uSeed, parseFloat(data.seed) || 0);
				gl.uniform1f(U.uMorph, p.morph);
				gl.uniform2f(U.uMouse, mouse.x, mouse.y);
				gl.drawArrays(gl.TRIANGLES, 0, 3);
				// The first frames fade in over the panel's background.
				p.born = p.born || now;
				p.ctx.globalAlpha = calm() ? 1 : Math.min(1, 0.1 + (now - p.born) / 400);
				p.ctx.drawImage(src, 0, src.height - p.h, p.w, p.h, 0, 0, p.w, p.h);
			}

			function tick(now) {
				raf = 0;
				if (lost) return;
				var gap = last ? now - last : 0;
				last = now;
				// About a second of slow frames: step the resolution down to 0.6, then stop moving.
				// 30 fps is fine (phones in low-power mode); longer gaps are a pause, not a slow GPU.
				if (gap < 1000) slow = gap > 36 ? slow + gap : Math.max(0, slow - gap);
				if (slow > 1000) {
					slow = 0;
					if (quality > 0.6) { quality = Math.max(0.6, quality * 0.75); resize(); } else frozen = now;
					frame = 0;
				}
				if (touch && frame > 1 && (rest = !rest)) { play(); return; }
				mouse.x += (mouse.tx - mouse.x) * 0.06;
				mouse.y += (mouse.ty - mouse.y) * 0.06;
				if (!lead || !lead.visible) pickLead();
				panels.forEach(function (p, i) {
					if (p.visible && (frame < 2 || p === lead || (i + frame) % turns === 0)) draw(p, still.matches || saver ? 4 : 4 + (frozen || now) / 1000, now);
				});
				frame++;
				play();
				if (!raf) last = 0;
			}
			function play() {
				var on = panels.some(function (p) { return p.visible; });
				if (!raf && on && !document.hidden && !lost && (!calm() || frame < 2)) raf = requestAnimationFrame(tick);
			}
			function redraw() { if (lost) return; resize(); frame = 0; play(); }

			src.addEventListener('webglcontextlost', function () { lost = true; });
			document.addEventListener('visibilitychange', play);
			still.addEventListener('change', redraw);
			window.addEventListener('pointermove', function (e) {
				mouse.tx = e.clientX / window.innerWidth * 2 - 1;
				mouse.ty = 1 - e.clientY / window.innerHeight * 2;
			}, { passive: true });

			var io = new IntersectionObserver(function (entries) {
				entries.forEach(function (e) {
					panels.forEach(function (p) { if (p.el === e.target) p.visible = e.isIntersecting; });
				});
				lead = null;
				if (calm()) frame = 0;
				play();
			});
			// Covers window resizes and panels that start hidden, such as the menus.
			var ro = new ResizeObserver(redraw);
			var mo = new MutationObserver(function () { if (calm()) { frame = 0; play(); } });
			resize();
			panels.forEach(function (p) {
				io.observe(p.el);
				ro.observe(p.el);
				mo.observe(p.el, { attributes: true, attributeFilter: ['data-chrome', 'data-tone', 'data-seed', 'data-morph'] });
			});
		}
	}
})();
