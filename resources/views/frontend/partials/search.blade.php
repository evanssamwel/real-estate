<!-- SEARCH SECTION -->
<section class="ev-search-section {{ Request::is('/') ? 'ev-search-floating' : 'ev-search-inner' }}">
    <div class="container">
        <div class="ev-search-card">
            <form action="{{ route('search') }}" method="GET">
                <div class="row m-b-0 ev-search-row">
                    <div class="input-field col s12 m3">
                        <i class="material-icons ev-field-icon">place</i>
                        <input type="text" name="city" id="autocomplete-input" class="autocomplete ev-input" placeholder="City or neighborhood" value="{{ request('city') }}" autocomplete="off">
                    </div>

                    <div class="input-field col s6 m2">
                        <select name="type" class="browser-default ev-select">
                            <option value="">All Types</option>
                            <option value="house" {{ request('type') == 'house' ? 'selected' : '' }}>House / Villa</option>
                            <option value="apartment" {{ request('type') == 'apartment' ? 'selected' : '' }}>Apartment</option>
                        </select>
                    </div>

                    <div class="input-field col s6 m2">
                        <select name="purpose" class="browser-default ev-select">
                            <option value="">Buy or Rent</option>
                            <option value="sale" {{ request('purpose') == 'sale' ? 'selected' : '' }}>For Sale</option>
                            <option value="rent" {{ request('purpose') == 'rent' ? 'selected' : '' }}>For Rent</option>
                        </select>
                    </div>

                    <div class="input-field col s6 m2">
                        <select name="bedroom" class="browser-default ev-select">
                            <option value="">Bedrooms</option>
                            @if(isset($bedroomdistinct))
                                @foreach($bedroomdistinct as $bedroom)
                                    <option value="{{ $bedroom->bedroom }}" {{ request('bedroom') == $bedroom->bedroom ? 'selected' : '' }}>
                                        {{ $bedroom->bedroom }} {{ $bedroom->bedroom == 1 ? 'Bed' : 'Beds' }}
                                    </option>
                                @endforeach
                            @endif
                        </select>
                    </div>

                    <div class="input-field col s6 m2">
                        <input type="number" name="maxprice" id="maxprice" class="ev-input ev-input-noicon" placeholder="Max Price ($)" value="{{ request('maxprice') }}">
                    </div>

                    <div class="input-field col s12 m1">
                        <button class="btn ev-search-btn waves-effect waves-light w100" type="submit" title="Search properties">
                            <i class="material-icons">search</i>
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</section>
