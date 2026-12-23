<x-filament-panels::page>
    <div class="ajo-dash">
        <div class="rise" style="--i:0;margin-bottom:20px"><h1 class="h1">{{ $greeting }}, {{ $name }}</h1></div>

        <div class="grid">
            <section class="card t3 fx rise" style="--i:1">
                <small class="mut z2">Pipeline value</small>
                <div class="big z1" data-n="{{ $pipeline }}" data-p="Rp " data-compact>Rp 0</div>
                <span class="chip up z2">{{ $open }} open {{ \Illuminate\Support\Str::plural('inquiry', $open) }}</span>
                <div class="r2 z2">
                    <a class="btn hot mag press" href="{{ $urls['inquiries'] }}?action=create">New inquiry</a>
                    <a class="btn mag press" href="{{ $urls['projects'] }}?action=create">New project</a>
                </div>
                <div class="well">
                    <small class="mut">Services</small>
                    <div class="wal">
                        @foreach ($services->take(3) as $i => $s)
                            <a class="w fx lift rise" style="--i:{{ 5 + $i }}" href="{{ $urls['services'] }}">
                                <b class="clamp">{{ $s->title }}</b>
                                <small class="mut">{{ is_countable($s->deliverables) ? count($s->deliverables) : 0 }} deliverables</small>
                                <small class="{{ $s->is_active ? 'ok' : 'mut' }}">{{ $s->is_active ? 'Active' : 'Inactive' }}</small>
                            </a>
                        @endforeach
                    </div>
                </div>
            </section>

            <section class="tiles">
                @foreach ($tiles as $i => [$label, $value, $note, $slug])
                    <a class="tile t3 fx rise {{ $i ? '' : 'hot' }}" style="--i:{{ 2 + $i }}" href="{{ $urls[$slug] }}">
                        <small class="z2">{{ $label }}</small>
                        <div class="big z1" data-n="{{ $value }}">0</div>
                        @if ($note)<span class="chip z2 {{ $i ? 'up' : '' }}">{{ $note }}</span>@endif
                    </a>
                @endforeach
            </section>

            <section class="card fx lift rise" style="--i:3">
                <h3 class="ttl">Total inquiries</h3>
                <div class="chart">
                    <div class="lgd"><span><i style="background:var(--gold)"></i>Handled</span><span><i style="background:var(--acc)"></i>New</span></div>
                    <div class="bars">
                        @foreach ($months as $i => $x)
                            <div class="col"><div class="stack">
                                <div class="bar p" style="--h:{{ $x['hw'] ?: 2 }}%;--i:{{ $i }}"></div>
                                <div class="bar l" style="--h:{{ $x['ho'] ?: 2 }}%;--i:{{ $i + 1 }}"></div>
                            </div>{{ $x['m'] }}</div>
                        @endforeach
                    </div>
                </div>
            </section>

            <section class="card fx lift rise" style="--i:4">
                <h3 class="ttl">Active services</h3>
                <div class="meter"><i style="--w:{{ $services->count() ? round($activeServices / $services->count() * 100) : 0 }}%"></i></div>
                <div class="split"><b>{{ $activeServices }} <span class="mut">active of</span></b><b>{{ $services->count() }}</b></div>
            </section>

            <section class="card fx rise" style="--i:5">
                <div class="split"><h3 class="ttl">Featured projects</h3><a class="btn sm press" href="{{ $urls['projects'] }}">View all</a></div>
                <div class="cc">
                    @foreach ($featured as $i => $p)
                        <div class="flip" x-data="{ on: false }" x-on:click="on = !on" x-bind:class="{ on }" tabindex="0" role="button" x-on:keydown.enter="on = !on">
                            <div class="fi">
                                <div class="cd {{ $i ? 'b' : 'a' }}"><span class="tg">{{ $p->status_label }}</span><b>{{ $p->title }}</b></div>
                                <div class="cd k">
                                    <div>@foreach (array_slice((array) $p->tech_stack, 0, 4) as $t)<span class="tag">{{ $t }}</span>@endforeach</div>
                                    <a class="lk" href="{{ $urls['projects'] }}" x-on:click.stop>Open</a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </section>

            <section class="card fx rise" style="--i:6">
                <h3 class="ttl">Recent activities</h3>
                <div style="margin-top:14px">
                    <div class="dtw"><div class="tw"><div class="tx"><table>
                        <thead><tr><th>ID</th><th>Activity</th><th>Value</th><th>Status</th><th>Date</th></tr></thead>
                        <tbody>
                            @foreach ($feed as $i => $r)
                                <tr class="rise" style="--i:{{ $i + 3 }}">
                                    <td><code class="mono">{{ $r['id'] }}</code></td>
                                    <td><a class="pc" href="{{ $r['url'] }}"><span class="avc" style="--h:{{ 186 + (crc32($r['id']) % 34) }}">{{ mb_strtoupper(mb_substr($r['title'], 0, 1)) }}</span><b>{{ $r['title'] }}</b></a></td>
                                    <td><b>{{ $r['value'] }}</b></td>
                                    <td><span class="stt" data-s="{{ strtolower(str_replace(' ', '_', $r['status'])) }}">{{ $r['status'] }}</span></td>
                                    <td class="mut">{{ $r['at']?->format('d M Y, g:i A') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table></div></div></div>
                    <div class="ml">
                        @foreach ($feed as $i => $r)
                            <a class="li rise" style="--i:{{ $i + 3 }}" href="{{ $r['url'] }}">
                                <span class="avc" style="--h:{{ 186 + (crc32($r['id']) % 34) }}">{{ mb_strtoupper(mb_substr($r['title'], 0, 1)) }}</span>
                                <div class="lm"><b>{{ $r['title'] }}</b><small>{{ $r['id'] }} · {{ $r['at']?->format('d M Y') }}</small></div>
                                <div class="lr"><span class="v">{{ $r['value'] }}</span><span class="stt" data-s="{{ strtolower(str_replace(' ', '_', $r['status'])) }}">{{ $r['status'] }}</span></div>
                            </a>
                        @endforeach
                    </div>
                </div>
            </section>
        </div>
    </div>
</x-filament-panels::page>
