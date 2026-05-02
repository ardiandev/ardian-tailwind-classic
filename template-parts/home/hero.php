<section class="relative bg-slate-950 text-slate-400 border-b-2 border-slate-800 overflow-hidden">

	<!-- Dot grid background -->
	<div class="absolute inset-0 opacity-20 pointer-events-none"
		style="background-image: radial-gradient(#1e293b 1px, transparent 1px); background-size: 20px 20px;">
	</div>

	<div class="relative max-w-7xl mx-auto px-6 py-24 grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">

		<!-- LEFT: TEXT -->
		<div>
			<h1 class="text-5xl lg:text-7xl font-black tracking-tight text-white mb-6">
				Bill Jackson
			</h1>

			<p class="text-xl lg:text-2xl mb-8 border-l-4 border-lime-400 pl-4">
				Engineering WordPress with Tailwind.
			</p>

			<div class="flex flex-col sm:flex-row gap-4">
				<a href="#projects"
				   class="w-full sm:w-auto text-center px-8 py-4 border-2 border-lime-400 text-slate-950 bg-lime-400 font-semibold hover:bg-transparent hover:text-lime-400 transition">
					View Projects
				</a>

				<a href="#contact"
				   class="w-full sm:w-auto text-center px-8 py-4 border-2 border-slate-600 text-slate-300 hover:border-lime-400 hover:text-lime-400 transition">
					Contact Me
				</a>
			</div>
		</div>

		<!-- RIGHT: TERMINAL CARD -->
		<div class="border-2 border-slate-800 bg-slate-900 p-6 font-mono text-sm shadow-lg">

			<!-- Terminal header -->
			<div class="flex items-center justify-between mb-4 border-b border-slate-800 pb-2">
				<span class="text-slate-500">~/bill-jackson</span>
				<div class="flex gap-2">
					<span class="w-3 h-3 bg-red-500"></span>
					<span class="w-3 h-3 bg-yellow-500"></span>
					<span class="w-3 h-3 bg-green-500"></span>
				</div>
			</div>

			<!-- Code content -->
			<pre class="text-slate-300 leading-relaxed">
<span class="text-lime-400">const</span> developer = {
  name: <span class="text-amber-400">"Bill Jackson"</span>,
  stack: [<span class="text-amber-400">"WordPress"</span>, <span class="text-amber-400">"Tailwind"</span>],
  focus: <span class="text-amber-400">"Performance"</span>,
};

<span class="text-lime-400">export default</span> developer;
			</pre>

		</div>

	</div>

</section>
