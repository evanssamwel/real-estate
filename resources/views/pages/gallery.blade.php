@extends('frontend.layouts.app')

@section('content')

    <section class="ev-section ev-bg-soft">
        <div class="container">
            <div class="ev-section-header">
                <span class="ev-eyebrow">Visual Lookbook</span>
                <h2 class="ev-heading">Architectural Gallery</h2>
                <p class="ev-subheading">Click any photograph to view full-resolution details of our featured residences and interiors.</p>
            </div>

            <div class="row ev-grid-row">
                @foreach($galleries as $gallery)
                    @if(Storage::disk('public')->exists('gallery/'.$gallery->image) && $gallery->image)
                        <div class="col s12 m6 l4 ev-grid-col">
                            <div class="card ev-gallery-card">
                                <div class="card-image ev-gallery-media">
                                    <img class="materialboxed" src="{{ Storage::url('gallery/'.$gallery->image) }}" alt="EstateVista Residence Photo">
                                </div>
                            </div>
                        </div>
                    @endif
                @endforeach
            </div>

            <div class="m-t-30 m-b-30 center">
                {{ $galleries->links() }}
            </div>
        </div>
    </section>

@endsection

@section('scripts')
<script>
    $(document).ready(function(){
        $('.materialboxed').materialbox();
    });
</script>
@endsection
