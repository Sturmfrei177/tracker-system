{{-- Str::slug turns "Needs repair" into "needs-repair", which picks the colour in style.css. --}}
<span class="condition condition-{{ Str::slug($instrument->condition) }}">{{ $instrument->condition }}</span>
