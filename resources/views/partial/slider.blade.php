@php use Illuminate\Support\Str; @endphp

<main id="render-page" class="container my-9 d-flex justify-content-center">
    <div class="w-100" style="max-width: 1100px;">
        <form action="javascript:;" id="form-rekomendasi">
            <div class="row">
                <div class="col-12">
                    <h3 class="mb-4 text-center text-pink fw-bold">
                        Apa yang Menjadi Prioritas Anda?
                    </h3>
                </div>
            </div>

            <div class="row row-cols-1 row-cols-md-2 g-4 justify-content-center">
                
                @foreach ($kriterias as $key => $kriteria)
                    @php
                        $text = Str::lower($kriteria->kriteria);

                        $labelMap = [
                            'harga' => [
                                ' <i class="bi bi-cash-coin me-1 text-pink"></i>Mahal',
                                '<i class="bi bi-tags-fill me-1 text-pink"></i>Murah',
                            ],
                            'motor power' => [
                                ' <i class="bi bi-wind me-1 text-pink"></i>Ringan',
                                ' <i class="bi bi-lightning-charge-fill me-1 text-pink"></i>Bertenaga',
                            ],
                            'battery' => [
                                '<i class="bi bi-battery-half me-1 text-pink"></i>48V/12Ah',
                                '<i class="bi bi-battery-full me-1 text-pink"></i>48V/20Ah',
                            ],
                            'jenis battery' => [
                                '<i class="bi bi-battery-half me-1 text-pink"></i>SLA',
                                '<i class="bi bi-battery-full me-1 text-pink"></i>Lithium',
                            ],
                            'jarak tempuh' => [
                                ' <i class="bi bi-geo me-1 text-pink"></i>Dekat',
                                ' <i class="bi bi-signpost me-1 text-pink"></i>Jauh',
                            ],
                            'daya angkut' => [
                                ' <i class="bi bi-box me-1 text-pink"></i>Ringan',
                                ' <i class="bi bi-truck-front me-1 text-pink"></i>Kuat',
                            ],
                            'kecepatan' => [
                                ' <i class="bi bi-hourglass me-1 text-pink"></i>Santai',
                                ' <i class="bi bi-rocket-takeoff me-1 text-pink"></i>Gasspoll',
                            ],
                            'rem' => [
                                ' <i class="bi bi-circle-half me-1 text-pink"></i>Tromol',
                                ' <i class="bi bi-circle-fill me-1 text-pink"></i>Cakram',
                            ],
                            'bobot' => [
                                ' <i class="bi bi-box-seam-fill me-1 text-pink"></i>Berat',
                                ' <i class="bi bi-lightbulb me-1 text-pink"></i>Ringan',
                            ],
                            'fitur' => [
                                ' <i class="bi bi-key me-1 text-pink"></i>Remote',
                                ' <i class="bi bi-wifi me-1 text-pink"></i>NFC',
                            ],
                            'diameter ban' => [
                                ' <i class="bi bi-circle me-1 text-pink"></i>Kecil',
                                ' <i class="bi bi-circle-fill me-1 text-pink"></i>Besar',
                            ],
                        ];

                        $tooltipMap = [
                            'harga' => [
                                'Rp. 3,40 - < 3,82 juta',
                                'Rp. 3,82 - < 4,24 juta',
                                'Rp. 4,24 - < 4,66 juta',
                                'Rp. 4,66 - < 5,08 juta',
                                'Rp. 5,08 - < 5,50 juta',
                                'Rp. 5,50 - < 5,92 juta',
                                'Rp. 5,92 - < 6,34 juta',
                                'Rp. 6,34 - < 6,76 juta',
                                'Rp. 6,76 - < 7,18 juta',
                                'Rp. 7,18 - 7,60 juta',
                            ],
                            'motor power' => [
                                '450 - < 535',
                                '535 - < 620',
                                '620 - < 705',
                                '705 - < 790',
                                '790 - 875',
                            ],
                            'battery' => [
                                '48V/12Ah',
                                '48V/20Ah'
                            ],
                            'jenis battery' => [
                                'SLA',
                                'Lithium-ion'
                            ],
                            'jarak tempuh' => [
                                '40 Km',
                                '45 Km',
                                '50 Km',
                                '60 Km',
                                '75 Km',
                            ],
                            'daya angkut' => [
                                '130 Kg',
                                '150 Kg',
                                '180 Kg'
                            ],
                            'kecepatan' => [
                                '25 - < 29 Km/jam',
                                '29 - < 33 Km/jam',
                                '33 - < 37 Km/jam',
                                '37 - < 41 Km/jam',
                                '41 - 45 Km/jam',
                            ],
                            'rem' => [
                                'Tromol',
                                'Cakram & Tromol',
                                'Cakram'
                            ],
                            'bobot' => [
                                '48 - 54 Kg',
                                '55 - 61 Kg',
                                '62 - 67 Kg',
                                '68 - 73 Kg',
                                '64 - 80 Kg',
                            ],
                            'fitur' => [
                                'Remote',
                                'NFC'
                            ],
                            'diameter ban' => [
                                '⚫ Ban besar lebih nyaman di jalan rusak',
                                '⚪ Ban kecil lebih lincah di perkotaan',
                            ],
                        ];

                        $mappingKata = [
                            'harga' => ['harga'],
                            'motor power' => ['motor', 'watt'],
                            'jenis battery' => ['jenis baterai', 'jenis battery'],
                            'battery' => ['baterai', 'battery'],
                            'jarak tempuh' => ['jarak'],
                            'daya angkut' => ['daya angkut'],
                            'kecepatan' => ['kec', 'kecepatan'],
                            'rem' => ['rem'],
                            'bobot' => ['bobot'],
                            'fitur' => ['fitur'],
                            'diameter ban' => ['ban', 'diameter'],
                        ];
                        $steps = [
                            [0, 1, 2, 3, 4, 5, 6, 7, 8, 9, 10],
                            [0, 1, 2, 3, 4, 5],
                            [0, 3, 5],
                            [0, 1, 5],
                            [0, 1, 2, 3, 4, 5],
                            [0, 1, 3, 5],
                            [0, 1, 2, 3, 4, 5],
                            [0, 1, 3, 5],
                            [0, 1, 2, 3, 4, 5],
                            [0, 3, 5]
                        ];

                        $label = [
                            '<i class="bi bi-chevron-left me-1"></i>Kurang',
                            '<i class="bi bi-chevron-right me-1"></i>Lebih',
                        ];
                        $tooltip = ['Deskripsi kanan', 'Deskripsi kiri'];
                        foreach ($mappingKata as $keyword => $aliases) {
                            foreach ($aliases as $alias) {
                                if (Str::contains($text, Str::lower($alias))) {
                                    $label = $labelMap[$keyword];
                                    $tooltip = $tooltipMap[$keyword];
                                    break 2;
                                }
                            }
                        }
                    @endphp

                    <div class="col d-flex justify-content-center">
                        <div class="card shadow-sm border-0 h-100 w-100" style="max-width: 500px;">
                            <div class="card-body">
                                <label class="form-label fw-semibold text-pink slider-label d-block">
                                    {{ $kriteria->kriteria }}
                                </label>
                                <span id="tooltip{{ $key }}"
                                    class="badge bg-light text-dark border border-pink small mb-2 tooltip-slide">
                                    <i class="bi bi-info-circle-fill text-pink me-1"></i>
                                    <span class="tooltip-text"></span>
                                </span>

                                <div class="d-flex justify-content-between small text-muted mb-1">
                                    <span>{!! $label[0] !!}</span>
                                    <span>{!! $label[1] !!}</span>
                                </div>

                                <div class="d-flex align-items-center">
                                    <div class="position-relative flex-grow-1">
                                        <input type="range" class="d-none" name="bobot_kriteria[]" id="bobot-kriteria-{{ $key }}">
                                        <input type="range" class="form-range pink-slider w-100"
                                            min="0" max="{{ count($steps[$key]) - 1 }}" step="1"
                                            value="0"
                                            oninput="
                                                const values = @json($steps[$key]);
                                                document.getElementById('sliderVal{{ $key }}').textContent = values[this.value];
                                                document.getElementById('bobot-kriteria-{{ $key }}').value = values[this.value];
                                                const val = parseInt(this.value);
                                                const tooltipEl = document.querySelector('#tooltip{{ $key }}');
                                                const tooltipText = tooltipEl.querySelector('.tooltip-text');

                                                if (val === 0) {
                                                    tooltipEl.classList.remove('show');
                                                } else {
                                                    tooltipEl.classList.add('show');
                                                    switch(val){
                                                        case 1: tooltipText.textContent = '{{ $tooltip[0] }}'; break;
                                                        case 2: tooltipText.textContent = '{{ isset($tooltip[1]) ? $tooltip[1] : '' }}'; break;
                                                        case 3: tooltipText.textContent = '{{ isset($tooltip[2]) ? $tooltip[2] : '' }}'; break;
                                                        case 4: tooltipText.textContent = '{{ isset($tooltip[3]) ? $tooltip[3] : '' }}'; break;
                                                        case 5: tooltipText.textContent = '{{ isset($tooltip[4]) ? $tooltip[4] : '' }}'; break;
                                                        case 6: tooltipText.textContent = '{{ isset($tooltip[5]) ? $tooltip[5] : '' }}'; break;
                                                        case 7: tooltipText.textContent = '{{ isset($tooltip[6]) ? $tooltip[6] : '' }}'; break;
                                                        case 8: tooltipText.textContent = '{{ isset($tooltip[7]) ? $tooltip[7] : '' }}'; break;
                                                        case 9: tooltipText.textContent = '{{ isset($tooltip[8]) ? $tooltip[8] : '' }}'; break;
                                                        case 10: tooltipText.textContent = '{{ isset($tooltip[9]) ? $tooltip[9] : '' }}'; break;
                                                    }
                                                }
                                            ">
                                        <div
                                            class="d-flex justify-content-between position-absolute top-100 start-0 w-100 small text-muted mt-1 px-1">
                                            @foreach ($steps[$key] as $item)
                                                <span>{{ $item }}</span>
                                            @endforeach
                                        </div>

                                    </div>
                                    <span id="sliderVal{{ $key }}" class="badge bg-pink fs-6 ms-3">0</span>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="text-center" style="margin-top: 90px;">
                <button class="btn btn-pink px-4 py-2 fw-semibold" id="search-rekomendasi">
                    <i class="bi bi-lightning-fill me-1"></i> Lihat rekomendasi
                </button>
            </div>
        </form>
    </div>
</main>
