@php
    $clientele = [
        ['image' => 'iebc.jpg', 'name' => 'IEBC'],
        ['image' => 'golf.png', 'name' => 'Muthaiga Golf Club'],
        ['image' => 'gtbank-logo.jpeg', 'name' => 'GTBank'],
        ['image' => '1_2QQEZmuXPiUUfAT1SI4KpA@2x.png', 'name' => '5X'],
        ['image' => 'sapro.jpg', 'name' => 'Sapro'],
        ['image' => 'dalberg.jpg', 'name' => 'Dalberg'],
        ['image' => 'timcon.jpg', 'name' => 'Timcon Associates'],
        ['image' => 'cic.jpg', 'name' => 'CIC'],
        ['image' => 'xeon.jpg', 'name' => 'Xeon Technologies'],
        ['image' => 'logo-prialto.jpg', 'name' => 'Prialto'],
        ['image' => '1648019306229.jpg', 'name' => 'Client'],
        ['image' => 'Dimension_Data_logo.jpg', 'name' => 'Dimension Data'],
        ['image' => 'brightermonday.webp', 'name' => 'BrighterMonday'],
        ['image' => 'mydawa.jpg', 'name' => 'My Dawa'],
        ['image' => 'Ledrad.jpg', 'name' => 'Ledrad'],
        ['image' => 'pula_color_logo-1.svg', 'name' => 'Pula'],
        ['image' => 'SunCulture-1024x387-1-1.png', 'name' => 'SunCulture'],
        ['image' => 'Siginon-Group-main.png', 'name' => 'Siginon Group'],
        ['image' => 'Educate.png', 'name' => 'Educate'],
        ['image' => 'loho_learning_logo.jpeg', 'name' => 'Loho Learning'],
    ];
    $clientRows = array_chunk($clientele, (int) ceil(count($clientele) / 2));
@endphp

<section class="clientele-section sponsors-section style-two">
    <div class="auto-container">
        <div class="sec-title centered">
            <div class="title">Our Clientele</div>
        </div>

        <div class="clientele-carousel" aria-label="Our clients">
            @foreach ($clientRows as $rowIndex => $clients)
                <div class="clientele-track-window">
                    <div class="clientele-track {{ $rowIndex === 1 ? 'clientele-track-reverse' : '' }}">
                        @foreach ([false, true] as $isDuplicate)
                            <div class="clientele-track-group" @if ($isDuplicate) aria-hidden="true" @endif>
                                @foreach ($clients as $client)
                                    <div class="clientele-item">
                                        <img src="{{ url('/') }}/uploads/clients/{{ $client['image'] }}" alt="{{ $isDuplicate ? '' : $client['name'] }}" @if ($isDuplicate) tabindex="-1" @endif>
                                    </div>
                                @endforeach
                            </div>
                        @endforeach
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
