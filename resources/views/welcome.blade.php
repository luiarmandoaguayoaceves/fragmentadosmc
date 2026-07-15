<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>{{ config('app.name', 'MotoClub Fragmentados') }}</title>

        @fonts

        <!-- Styles / Scripts -->
        @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
            @vite(['resources/css/app.css', 'resources/js/app.js'])
        @endif
    </head>
    <body class="bg-[#0a0a0a] text-[#f7f7f5] antialiased">
        <div class="relative overflow-hidden min-h-screen">
            <div class="absolute inset-0 bg-[radial-gradient(circle_at_top_left,_rgba(255,83,3,0.18),_transparent_28%),radial-gradient(circle_at_bottom_right,_rgba(255,255,255,0.08),_transparent_22%)]"></div>
            <div class="relative z-10 mx-auto max-w-7xl px-6 py-6">
                <header class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
                    <a href="#" class="inline-flex items-center gap-3 text-base font-black uppercase tracking-[0.2em] text-white">
                        <span class="inline-flex h-12 w-12 items-center justify-center rounded-full bg-white/10 text-white shadow-[0_20px_80px_rgba(255,255,255,0.12)] overflow-hidden">
                            <img src="{{ asset('storage/logo/file.jpg') }}" alt="Logo Fragmentados MC" class="h-full w-full object-cover" />
                        </span>
                        <span class="leading-tight">
                            <span class="block text-xs tracking-[0.35em] text-[#f3f0eb]/70">Fragmentados</span>
                            <span class="block text-lg uppercase">MC</span>
                        </span>
                    </a>
                    <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:gap-6">
                        <nav class="flex flex-wrap items-center gap-3 text-sm text-[#d9d9d5]/80">
                            <a href="#about" class="transition hover:text-white">Nosotros</a>
                            <a href="#gallery" class="transition hover:text-white">Viajes</a>
                            <a href="#rutas" class="transition hover:text-white">Rutas</a>
                            <a href="#events" class="transition hover:text-white">Eventos</a>
                        </nav>
                        @if (Route::has('login'))
                            <div class="flex items-center gap-2">
                                @auth
                                    <a href="{{ url('/dashboard') }}" class="rounded-full border border-white/20 bg-white/10 px-4 py-2 text-sm font-semibold text-white transition hover:bg-white/20">Dashboard</a>
                                @else
                                    <a href="{{ route('login') }}" class="rounded-full border border-white/20 bg-white/10 px-4 py-2 text-sm font-semibold text-white transition hover:bg-white/20">Ingresar</a>
                                    @if (Route::has('register'))
                                        <a href="{{ route('register') }}" class="rounded-full bg-[#f84d2d] px-4 py-2 text-sm font-semibold text-white transition hover:bg-[#ff6347]">Registrarse</a>
                                    @endif
                                @endauth
                            </div>
                        @endif
                    </div>
                </header>

                <main class="mt-12 grid gap-10 lg:grid-cols-[1.1fr_0.9fr] items-center">
                    <div class="space-y-6">
                        <div class="inline-flex items-center gap-2 rounded-full border border-white/10 bg-white/5 px-4 py-2 text-sm text-white/90">
                            <span class="inline-flex h-2.5 w-2.5 rounded-full bg-[#f84d2d]"></span>
                            Club de moteros con pasión por el camino.
                        </div>
                        <div class="space-y-4">
                            <h1 class="text-4xl font-black tracking-tight text-white sm:text-5xl lg:text-6xl">Viajes, reseñas y eventos<br class="hidden sm:block">para tu motoclub.</h1>
                            <p class="max-w-2xl text-base leading-8 text-[#d9d9d5]/85 sm:text-lg">Comparte fotos de rutas, guarda recuerdos de cada viaje y mantente al tanto de los próximos encuentros del club.</p>
                        </div>
                        <div class="flex flex-col gap-4 sm:flex-row sm:items-center">
                            <a href="#events" class="inline-flex items-center justify-center rounded-full bg-[#f84d2d] px-6 py-3 text-base font-semibold text-white shadow-[0_20px_60px_rgba(248,77,45,0.24)] transition hover:bg-[#ff6347]">Ver eventos</a>
                            <a href="#gallery" class="inline-flex items-center justify-center rounded-full border border-white/15 bg-white/5 px-6 py-3 text-base font-semibold text-white transition hover:border-white/30 hover:bg-white/10">Explorar viajes</a>
                        </div>
                        <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-3">
                            <div class="rounded-[1.75rem] border border-white/10 bg-white/5 p-6 shadow-[0_40px_90px_rgba(0,0,0,0.18)]">
                                <span class="text-sm uppercase tracking-[0.3em] text-[#f84d2d]">+120</span>
                                <p class="mt-3 text-lg font-semibold text-white">Rutas realizadas</p>
                            </div>
                            <div class="rounded-[1.75rem] border border-white/10 bg-white/5 p-6 shadow-[0_40px_90px_rgba(0,0,0,0.18)]">
                                <span class="text-sm uppercase tracking-[0.3em] text-[#f84d2d]">5 estrellas</span>
                                <p class="mt-3 text-lg font-semibold text-white">Reseñas del club</p>
                            </div>
                            <div class="rounded-[1.75rem] border border-white/10 bg-white/5 p-6 shadow-[0_40px_90px_rgba(0,0,0,0.18)]">
                                <span class="text-sm uppercase tracking-[0.3em] text-[#f84d2d]">Eventos</span>
                                <p class="mt-3 text-lg font-semibold text-white">Encuentros futuros</p>
                            </div>
                        </div>
                    </div>
                    <div class="relative overflow-hidden rounded-[2rem] border border-white/10 bg-[#111111] shadow-[0_60px_120px_rgba(0,0,0,0.3)]">
                        <img src="https://images.unsplash.com/photo-1542293787938-c9e299b8801d?auto=format&fit=crop&w=900&q=80" alt="Moto en carretera" class="h-full w-full object-cover brightness-[0.85] transition duration-500 hover:scale-105" loading="lazy" />
                        <div class="absolute inset-0 bg-gradient-to-t from-[#0a0a0a]/90 via-transparent to-transparent"></div>
                        <div class="absolute bottom-6 left-6 right-6 rounded-3xl border border-white/10 bg-black/40 p-5 backdrop-blur-sm">
                            <div class="text-xs uppercase tracking-[0.3em] text-[#f84d2d]">Próxima ruta</div>
                            <h2 class="mt-2 text-xl font-semibold text-white">Ruta nocturna a la costa</h2>
                            <p class="mt-2 text-sm leading-6 text-[#d9d9d5]/80">Fotos, reseñas y el mejor ambiente para los amantes de la carretera.</p>
                        </div>
                    </div>
                </main>
            </div>

            <section id="about" class="relative z-10 border-t border-white/10 bg-[#090909] py-20">
                <div class="mx-auto max-w-6xl px-6">
                    <div class="grid gap-12 lg:grid-cols-[0.9fr_0.7fr] lg:items-end">
                        <div>
                            <p class="text-sm uppercase tracking-[0.35em] text-[#f84d2d]">Acerca del club</p>
                            <h2 class="mt-4 text-3xl font-bold text-white sm:text-4xl">Un espacio para viajeros en dos ruedas.</h2>
                            <p class="mt-6 max-w-2xl leading-8 text-[#d9d9d5]/85">Fragmentados MC reúne a motoristas que buscan rutas, comunidad y recuerdos compartidos. Aquí guardamos las mejores fotos, reseñas de caminos y toda la información de las aventuras pasadas y futuras.</p>
                        </div>
                        <div class="space-y-4 rounded-[2rem] border border-white/10 bg-white/5 p-8 shadow-[0_30px_90px_rgba(0,0,0,0.2)]">
                            <div class="flex items-start gap-4">
                                <div class="mt-1 h-10 w-10 rounded-2xl bg-[#f84d2d]/15 text-[#f84d2d] flex items-center justify-center">1</div>
                                <div>
                                    <h3 class="text-lg font-semibold text-white">Galería de viajes</h3>
                                    <p class="mt-2 text-sm leading-6 text-[#d9d9d5]/80">Fotos e historias de cada salida.</p>
                                </div>
                            </div>
                            <div class="flex items-start gap-4">
                                <div class="mt-1 h-10 w-10 rounded-2xl bg-[#f84d2d]/15 text-[#f84d2d] flex items-center justify-center">2</div>
                                <div>
                                    <h3 class="text-lg font-semibold text-white">Rutas detalladas</h3>
                                    <p class="mt-2 text-sm leading-6 text-[#d9d9d5]/80">Mapas y recomendaciones para cada trayecto.</p>
                                </div>
                            </div>
                            <div class="flex items-start gap-4">
                                <div class="mt-1 h-10 w-10 rounded-2xl bg-[#f84d2d]/15 text-[#f84d2d] flex items-center justify-center">3</div>
                                <div>
                                    <h3 class="text-lg font-semibold text-white">Eventos futuros</h3>
                                    <p class="mt-2 text-sm leading-6 text-[#d9d9d5]/80">Encuentros mensuales y planes especiales.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <section id="gallery" class="relative z-10 py-20">
                <div class="mx-auto max-w-6xl px-6">
                    <div class="flex flex-col gap-4 md:flex-row md:items-end md:justify-between">
                        <div>
                            <p class="text-sm uppercase tracking-[0.35em] text-[#f84d2d]">Galería</p>
                            <h2 class="mt-4 text-3xl font-bold text-white sm:text-4xl">Viajes memorables y fotografías reales.</h2>
                        </div>
                        <p class="max-w-xl text-sm leading-7 text-[#d9d9d5]/80">Cada salida tiene su álbum: paisajes, paradas, fogatas y el espíritu del club en cada kilómetro.</p>
                    </div>
                    <div class="mt-10 grid gap-6 md:grid-cols-2 xl:grid-cols-3">
                        <article class="overflow-hidden rounded-[2rem] border border-white/10 bg-[#0f0f0f] shadow-[0_40px_90px_rgba(0,0,0,0.2)]">
                            <img src="https://images.unsplash.com/photo-1517841905240-472988babdf9?auto=format&fit=crop&w=900&q=80" alt="Viaje de moto" class="h-64 w-full object-cover" loading="lazy" />
                            <div class="p-6">
                                <span class="text-xs uppercase tracking-[0.25em] text-[#f84d2d]">Sierra del Valle</span>
                                <h3 class="mt-4 text-2xl font-semibold text-white">Cruce largo al amanecer</h3>
                                <p class="mt-3 text-sm leading-6 text-[#d9d9d5]/80">Rutas, paradas y reseñas completas de la escapada de primavera.</p>
                            </div>
                        </article>
                        <article class="overflow-hidden rounded-[2rem] border border-white/10 bg-[#0f0f0f] shadow-[0_40px_90px_rgba(0,0,0,0.2)]">
                            <img src="https://images.unsplash.com/photo-1445964047600-cdbdb873673d?auto=format&fit=crop&w=900&q=80" alt="Motos estacionadas" class="h-64 w-full object-cover" loading="lazy" />
                            <div class="p-6">
                                <span class="text-xs uppercase tracking-[0.25em] text-[#f84d2d]">Costa Libre</span>
                                <h3 class="mt-4 text-2xl font-semibold text-white">Encuentro y fogata</h3>
                                <p class="mt-3 text-sm leading-6 text-[#d9d9d5]/80">Fotos del viaje a la playa con compañeros y rutas recomendadas.</p>
                            </div>
                        </article>
                        <article class="overflow-hidden rounded-[2rem] border border-white/10 bg-[#0f0f0f] shadow-[0_40px_90px_rgba(0,0,0,0.2)]">
                            <img src="https://images.unsplash.com/photo-1511733897356-1a15bb8fa8ef?auto=format&fit=crop&w=900&q=80" alt="Rider en carretera" class="h-64 w-full object-cover" loading="lazy" />
                            <div class="p-6">
                                <span class="text-xs uppercase tracking-[0.25em] text-[#f84d2d]">Ruta Panorámica</span>
                                <h3 class="mt-4 text-2xl font-semibold text-white">Ojas en la autopista</h3>
                                <p class="mt-3 text-sm leading-6 text-[#d9d9d5]/80">Un recorrido con las mejores vistas y los consejos de nuestros riders.</p>
                            </div>
                        </article>
                    </div>
                </div>
            </section>

            <section id="rutas" class="relative z-10 border-t border-white/10 bg-[#090909] py-20">
                <div class="mx-auto max-w-6xl px-6">
                    <div class="grid gap-12 lg:grid-cols-[0.9fr_0.7fr]">
                        <div>
                            <p class="text-sm uppercase tracking-[0.35em] text-[#f84d2d]">Rutas</p>
                            <h2 class="mt-4 text-3xl font-bold text-white sm:text-4xl">Rutas para todos los estilos.</h2>
                            <p class="mt-6 max-w-2xl leading-8 text-[#d9d9d5]/85">Explora caminos tranquilos de montaña, rutas clásicas en la costa y salidas nocturnas con datos prácticos para cada moto y grupo.</p>
                        </div>
                        <div class="space-y-4">
                            <div class="rounded-[2rem] border border-white/10 bg-white/5 p-6 shadow-[0_30px_80px_rgba(0,0,0,0.18)]">
                                <h3 class="text-xl font-semibold text-white">Ruta de la Sierra</h3>
                                <p class="mt-3 text-sm leading-6 text-[#d9d9d5]/80">200 km de curvas suaves, miradores y una noche en cabañas.</p>
                            </div>
                            <div class="rounded-[2rem] border border-white/10 bg-white/5 p-6 shadow-[0_30px_80px_rgba(0,0,0,0.18)]">
                                <h3 class="text-xl font-semibold text-white">Costa del Sol</h3>
                                <p class="mt-3 text-sm leading-6 text-[#d9d9d5]/80">Ruta costera con playas, gastronomía y tramos perfectos.</p>
                            </div>
                            <div class="rounded-[2rem] border border-white/10 bg-white/5 p-6 shadow-[0_30px_80px_rgba(0,0,0,0.18)]">
                                <h3 class="text-xl font-semibold text-white">Noche radiante</h3>
                                <p class="mt-3 text-sm leading-6 text-[#d9d9d5]/80">Salida nocturna con tips de seguridad y paradas especiales.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <section id="reviews" class="relative z-10 py-20">
                <div class="mx-auto max-w-6xl px-6">
                    <div class="flex flex-col gap-4 md:flex-row md:items-end md:justify-between">
                        <div>
                            <p class="text-sm uppercase tracking-[0.35em] text-[#f84d2d]">Reseñas</p>
                            <h2 class="mt-4 text-3xl font-bold text-white sm:text-4xl">Qué dicen nuestros miembros.</h2>
                        </div>
                        <p class="max-w-xl text-sm leading-7 text-[#d9d9d5]/80">Opiniones reales de quienes ya han vivido las rutas, la comunidad y los eventos del club.</p>
                    </div>
                    <div class="mt-10 grid gap-6 lg:grid-cols-3">
                        <article class="rounded-[2rem] border border-white/10 bg-[#0f0f0f] p-8 shadow-[0_40px_90px_rgba(0,0,0,0.15)]">
                            <p class="text-lg leading-8 text-[#d9d9d5]/90">“La mejor comunidad motera: rutas muy bien planificadas, reseñas útiles y un ambiente que invita a seguir viajando juntos.”</p>
                            <div class="mt-6 flex items-center gap-3">
                                <div class="flex h-12 w-12 items-center justify-center rounded-full bg-[#f84d2d]/15 text-[#f84d2d]">M</div>
                                <div>
                                    <p class="font-semibold text-white">Marcos R.</p>
                                    <p class="text-sm text-[#d9d9d5]/70">Rider y fotógrafo</p>
                                </div>
                            </div>
                        </article>
                        <article class="rounded-[2rem] border border-white/10 bg-[#0f0f0f] p-8 shadow-[0_40px_90px_rgba(0,0,0,0.15)]">
                            <p class="text-lg leading-8 text-[#d9d9d5]/90">“Encontré rutas nuevas para mi moto y una guía clara de cada tramo. Las fotos del viaje son increíbles.”</p>
                            <div class="mt-6 flex items-center gap-3">
                                <div class="flex h-12 w-12 items-center justify-center rounded-full bg-[#f84d2d]/15 text-[#f84d2d]">A</div>
                                <div>
                                    <p class="font-semibold text-white">Ana P.</p>
                                    <p class="text-sm text-[#d9d9d5]/70">Aventurera</p>
                                </div>
                            </div>
                        </article>
                        <article class="rounded-[2rem] border border-white/10 bg-[#0f0f0f] p-8 shadow-[0_40px_90px_rgba(0,0,0,0.15)]">
                            <p class="text-lg leading-8 text-[#d9d9d5]/90">“Me encanta que cada evento esté actualizado y se pueda reservar con antelación. Un recurso ideal para el motoclub.”</p>
                            <div class="mt-6 flex items-center gap-3">
                                <div class="flex h-12 w-12 items-center justify-center rounded-full bg-[#f84d2d]/15 text-[#f84d2d]">J</div>
                                <div>
                                    <p class="font-semibold text-white">Javier T.</p>
                                    <p class="text-sm text-[#d9d9d5]/70">Organizador</p>
                                </div>
                            </div>
                        </article>
                    </div>
                </div>
            </section>

            <section id="events" class="relative z-10 border-t border-white/10 bg-[#090909] py-20">
                <div class="mx-auto max-w-6xl px-6">
                    <div class="flex flex-col gap-4 md:flex-row md:items-end md:justify-between">
                        <div>
                            <p class="text-sm uppercase tracking-[0.35em] text-[#f84d2d]">Eventos futuros</p>
                            <h2 class="mt-4 text-3xl font-bold text-white sm:text-4xl">No te pierdas las próximas salidas.</h2>
                        </div>
                        <p class="max-w-xl text-sm leading-7 text-[#d9d9d5]/80">Sesiones abiertas al club y rutas especiales para cada temporada.</p>
                    </div>
                    <div class="mt-10 grid gap-6 lg:grid-cols-3">
                        <article class="rounded-[2rem] border border-white/10 bg-[#0f0f0f] p-8 shadow-[0_40px_90px_rgba(0,0,0,0.15)]">
                            <span class="text-xs uppercase tracking-[0.3em] text-[#f84d2d]">15 julio</span>
                            <h3 class="mt-4 text-2xl font-semibold text-white">Salida a Paraje Alto</h3>
                            <p class="mt-3 text-sm leading-6 text-[#d9d9d5]/80">Un día de curvas, miradores y cena grupal en la montaña.</p>
                            <div class="mt-6 inline-flex rounded-full bg-white/5 px-4 py-2 text-sm text-[#d9d9d5]">Plazas limitadas</div>
                        </article>
                        <article class="rounded-[2rem] border border-white/10 bg-[#0f0f0f] p-8 shadow-[0_40px_90px_rgba(0,0,0,0.15)]">
                            <span class="text-xs uppercase tracking-[0.3em] text-[#f84d2d]">02 agosto</span>
                            <h3 class="mt-4 text-2xl font-semibold text-white">Ruta nocturna urbana</h3>
                            <p class="mt-3 text-sm leading-6 text-[#d9d9d5]/80">Encuentro al atardecer, paseo por la ciudad y cierre en café 24h.</p>
                            <div class="mt-6 inline-flex rounded-full bg-white/5 px-4 py-2 text-sm text-[#d9d9d5]">Confirmar asistencia</div>
                        </article>
                        <article class="rounded-[2rem] border border-white/10 bg-[#0f0f0f] p-8 shadow-[0_40px_90px_rgba(0,0,0,0.15)]">
                            <span class="text-xs uppercase tracking-[0.3em] text-[#f84d2d]">20 septiembre</span>
                            <h3 class="mt-4 text-2xl font-semibold text-white">Encuentro de clásicos</h3>
                            <p class="mt-3 text-sm leading-6 text-[#d9d9d5]/80">Exhibición de motos clásicas y brunch para socios.</p>
                            <div class="mt-6 inline-flex rounded-full bg-white/5 px-4 py-2 text-sm text-[#d9d9d5]">Inscripción abierta</div>
                        </article>
                    </div>
                </div>
            </section>

            <footer class="relative z-10 py-12">
                <div class="mx-auto max-w-6xl px-6">
                    <div class="flex flex-col gap-6 border-t border-white/10 pt-8 text-sm text-[#d9d9d5]/80 sm:flex-row sm:items-center sm:justify-between">
                        <p>© {{ date('Y') }} MotoClub Fragmentados. Todos los derechos reservados.</p>
                        <div class="flex flex-wrap gap-4">
                            <a href="#about" class="transition hover:text-white">Acerca</a>
                            <a href="#gallery" class="transition hover:text-white">Galería</a>
                            <a href="#events" class="transition hover:text-white">Eventos</a>
                        </div>
                    </div>
                </div>
            </footer>
        </div>
    </body>
</html>
