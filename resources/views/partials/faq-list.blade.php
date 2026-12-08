@php($fid = $id ?? 'faq')
<div class="accordion accordion-flush faq-list" id="{{ $fid }}">
    @foreach ($faqs as $f)
        <div class="accordion-item">
            <h3 class="accordion-header">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#{{ $fid }}-{{ $f->id }}" aria-expanded="false" aria-controls="{{ $fid }}-{{ $f->id }}">{{ $f->question }}</button>
            </h3>
            <div id="{{ $fid }}-{{ $f->id }}" class="accordion-collapse collapse" data-bs-parent="#{{ $fid }}">
                <div class="accordion-body prose">{!! $f->answer !!}</div>
            </div>
        </div>
    @endforeach
</div>
