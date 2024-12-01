<div class="p-4">
    <div class="row">
        <div class="col-md-6 col-lg-12 col-xl-6 mb-3">
            <div class="additional_fields">
                <div class="mb-3">
                    <div class="title">
                        Additional Fields
                        <span class="tooltip_custom" data-toggle="tooltip"
                            data-placement="top" title=""
                            data-original-title="You can edit and sort these field">
                            <svg xmlns="http://www.w3.org/2000/svg"
                                width="16" height="16"
                                viewBox="0 0 24 24" fill="none"
                                stroke="#909090" stroke-width="2"
                                stroke-linecap="round" stroke-linejoin="round"
                                class="lucide lucide-info">
                                <circle cx="12" cy="12" r="10">
                                </circle>
                                <path d="M12 16v-4"></path>
                                <path d="M12 8h.01"></path>
                            </svg>
                        </span>
                    </div>
                </div>

                {{-- @php
                    $fieldsData = session('fields', $card->vcardSocials);
                @endphp --}}
                @php
                    // Retrieve session data if available
                    $fieldsData = session('fields', []);


                    // If session data exists, merge with the database values
                    if (!empty($fieldsData)) {
                        $dbFieldsData = $card->vcardSocials;
                        $fieldsData = array_merge($dbFieldsData->toArray(), $fieldsData);
                    } else {
                        $fieldsData = $card->vcardSocials;
                    }
                @endphp

                {{-- add social  field --}}
                <div id="sortable">
                    @foreach($fieldsData as $field)
                    {{-- @dd($field['id']) --}}
                    @php
                        $fieldCounter = $loop->iteration; // Starts from 1 instead of 0
                    @endphp
                    {{-- @dd($fields) --}}
                    @php
                        $id = is_object($field) ? $field->social_field_id : $field['id'];
                        $item = DB::table('fields_inputs')->where('id', $id)->first();
                        // dump($id);
                        $name = is_object($field) ? $field->name : $field['name'];
                        $url = is_object($field) ? $field->url : $field['url'];
                        $displayText = is_object($field) ? $field->display_text : $field['display_text'];
                        if($item->type == 'phone'){
                            $countryCode = is_object($field) ? $field->country_code : $field['countryCode'];
                        }
                        // $id = $field->social_field_id;
                        // dump($countryCode, $field->country_code, $field['countryCode']);
                    @endphp
                        <div class="add_social_field mb-3 bg-white border-light p-3 shadow-sm" id="parentDiv{{$fieldCounter}}" data-fieldcounter="{{$fieldCounter}}">
                            <div class="d-flex align-items-center justify-content-between mb-3">
                                <div class="d-flex align-items-center">
                                    <div class="sort_bar mr-3">
                                        <img src="{{ asset('assets/images/icons/sort.svg') }}" alt="Sort">
                                    </div>
                                    <div class="social_name">
                                        {{ ucfirst($name) }}
                                    </div>
                                </div>
                                <div class="close">
                                    <button type="button" class="remove border-0 bg-transparent" onclick="removeSocialField(this)">
                                        <img src="{{ asset('assets/images/icons/close.svg') }}" alt="Remove">
                                    </button>
                                </div>
                            </div>
                            <div class="input-form">
                                <div class="form-group">
                                    <div class="input-group">
                                        <span class="input-group-text bg-white border-right-0">
                                            <i class="{{ $item->icon }}"></i>
                                        </span>
                                        @if($item->type == 'link')
                                            <input type="url" name="{{ $name }}_{{$fieldCounter}}" id="input_{{$item->type}}_{{$fieldCounter}}" class="form-control {{$item->type}} social_input_{{$fieldCounter}} social-input input_value_{{$fieldCounter}}"
                                                placeholder="Enter {{ $name }} URL" value="{{ $url }}" data-id="{{$id}}" data-name={{$name}} {{ $item->base_link ? 'data-base_url='.$item->base_link : '' }}>

                                        @elseif ($item->type == 'phone')
                                            <input type="text" name="{{ $name }}_{{$fieldCounter}}" id="input_{{$item->type}}_{{$fieldCounter}}" class="form-control {{$item->type}} social_input_{{$fieldCounter}} social-input {{$item->type}} input_value_{{$fieldCounter}}"
                                                placeholder="Enter {{ $name }}" value="{{ $countryCode }}{{ $url }}" data-countryCode="{{ $countryCode }}" data-id="{{$id}}" data-name={{$name}}>
                                            <input type="hidden" name="{{ $name }}_country_code_{{$fieldCounter}}" class="country-code input_value_{{$fieldCounter}}" value="{{ $countryCode }}"  data-name={{ $name }}>

                                        @elseif($item->type == 'pdf')
                                            <input type="file" name="{{ $name }}_{{$fieldCounter}}" id="input_{{$item->type}}_{{$fieldCounter}}" class="form-control {{$item->type}} social-input input_value_{{$fieldCounter}}" accept=".pdf" data-id="{{$id}}" data-name={{$name}}>

                                        @elseif($item->type == 'date')
                                            <input type="text" name="{{ $name }}_{{$fieldCounter}}" id="input_{{$item->type}}_{{$fieldCounter}}" class="form-control {{$item->type}} social-input input_value_{{$fieldCounter}} datetime-picker" value="{{ $url }}"
                                                data-id="{{$id}}" data-name={{$name}}>

                                        @elseif($item->type == 'username' || $item->type == 'email')
                                            <input type="text" name="{{ $name }}_{{$fieldCounter}}" id="input_{{$item->type}}_{{$fieldCounter}}" class="form-control {{$item->type}} social_input_{{$fieldCounter}} social-input input_value_{{$fieldCounter}}"
                                                placeholder="Enter {{ $name }}" value="{{ $url }}" data-id="{{$id}}" data-name={{$name}} {{ $item->base_link ? 'data-base_url='.$item->base_link : '' }}>

                                        @elseif($item->type == 'address' || $item->type == 'note')
                                            <textarea name="{{ $name }}_{{$fieldCounter}}" id="input_{{$item->type}}_{{$fieldCounter}}" class="form-control {{$item->type}} social-input input_value_{{$fieldCounter}}"
                                                    placeholder="Enter {{ $name }}" rows="3" data-id="{{$id}}" data-name={{$name}}>{{ $url }}</textarea>

                                        @else
                                            <input type="text" name="{{ $name }}_{{$fieldCounter}}" id="input_{{$item->type}}_{{$fieldCounter}}" class="form-control {{$item->type}} social_input_{{$fieldCounter}} social-input {{$item->type}} input_value_{{$fieldCounter}}"
                                                placeholder="Enter {{ $name }}" value="{{ $url }}" data-id="{{$id}}" data-name={{$name}}>

                                        @endif
                                        {{-- <input type="text" name="{{ $name }}_{{$fieldCounter}}" id="input_{{$item->type}}_{{$fieldCounter}}" class="form-control social-input"
                                            placeholder="Enter {{ $name }} URL" value="{{ $url }}"> --}}
                                    </div>
                                </div>
                                {{-- @dd($item->label_dropdown_options) --}}
                                @if ($item->label_type == 'dropdown')
                                    @php
                                        $labelOptions = json_decode($item->label_dropdown_options);
                                    @endphp
                                    <div class="form-group m-0" bis_skin_checked="1">
                                        <select id="lable_{{$fieldCounter}}" name="label_{{$fieldCounter}}" class="form-control display_dropdown display_dropdown_{{$fieldCounter}}" data-fieldcounter="{{$fieldCounter}}">
                                            <option value="">No Label</option>
                                            @foreach ($labelOptions as $option)
                                                <option value="{{ $option }}" {{$displayText == $option ? 'selected' : ''}}>{{ ucfirst($option) }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                @else
                                    <div class="form-group m-0">
                                        <div class="input-group">
                                            <span class="input-group-text bg-white border-right-0" data-toggle="tooltip" data-placement="top"
                                                title="This is the text that appears on the card">
                                                <img src="{{ asset('assets/images/icons/info.svg') }}" alt="info">
                                            </span>
                                            <input type="text" name="label_{{ $fieldCounter }}" id="lable_{{ $fieldCounter }}"
                                                class="form-control  display_text display_text_{{ $fieldCounter }}" placeholder="Display Text" value="{{ $displayText }}" data-fieldcounter={{ $fieldCounter }}>
                                        </div>
                                    </div>
                                @endif
                            </div>
                        </div>
                    @endforeach

                    {{-- <div class="add_social_field mb-3 bg-white border-light p-3 shadow-sm">
                        <div
                            class="d-flex align-items-center justify-content-between mb-3">
                            <div class="d-flex align-items-center">
                                <div class="sort_bar mr-3">
                                    <img src="{{ asset('assets/images/icons/sort.svg') }}"
                                        alt="Sort">
                                </div>
                                <div class="social_name">
                                    Facebook
                                </div>
                            </div>
                            <div class="close">
                                <button type="button"
                                    class="remove border-0 bg-transparent"
                                    id="remove_facebook">
                                    <img src="{{ asset('assets/images/icons/close.svg') }}"
                                        alt="Remove">
                                </button>
                            </div>
                        </div>
                        <div class="input-form">
                            <div class="form-group">
                                <div class="input-group">
                                    <span
                                        class="input-group-text bg-white border-right-0">
                                        <i class="fab fa-facebook"></i>
                                    </span>
                                    <input type="text" name="facebook"
                                        id="facebook" class="form-control"
                                        placeholder="facebook.com/taponlink.com">
                                </div>
                            </div>
                            <div class="form-group m-0">
                                <div class="input-group">
                                    <span
                                        class="input-group-text bg-white border-right-0"
                                        data-toggle="tooltip" data-placement="top"
                                        title="This is the text that apppers ont the card">
                                        <img src="{{ asset('assets/images/icons/info.svg') }}"
                                            alt="info">
                                    </span>
                                    <input type="text" name="facebook_test"
                                        id="facebook_test" class="form-control"
                                        placeholder="Display Text">
                                </div>
                            </div>
                        </div>
                    </div> --}}

                    {{-- <div class="add_social_field mb-3 bg-white border-light p-3 shadow-sm">
                        <div
                            class="d-flex align-items-center justify-content-between mb-3">
                            <div class="d-flex align-items-center">
                                <div class="sort_bar mr-3">
                                    <img src="{{ asset('assets/images/icons/sort.svg') }}"
                                        alt="Sort">
                                </div>
                                <div class="social_name">
                                    Whatsapp
                                </div>
                            </div>
                            <div class="close">
                                <button type="button"
                                    class="remove border-0 bg-transparent"
                                    id="remove_whatsapp">
                                    <img src="{{ asset('assets/images/icons/close.svg') }}"
                                        alt="Remove">
                                </button>
                            </div>
                        </div>
                        <div class="input-form">
                            <div class="form-group">
                                <div class="input-group">
                                    <span
                                        class="input-group-text bg-white border-right-0">
                                        <i class="fab fa-whatsapp"></i>
                                    </span>
                                    <input type="text" name="whatsapp"
                                        id="whatsapp" class="form-control"
                                        placeholder="whatsapp.com/taponlink.com">
                                </div>
                            </div>
                            <div class="form-group m-0">
                                <div class="input-group">
                                    <span
                                        class="input-group-text bg-white border-right-0"
                                        data-toggle="tooltip" data-placement="top"
                                        title="This is the text that apppers ont the card">
                                        <img src="{{ asset('assets/images/icons/info.svg') }}"
                                            alt="info">
                                    </span>
                                    <input type="text" name="whatsapp_test"
                                        id="whatsapp_test" class="form-control"
                                        placeholder="Display Text">
                                </div>
                            </div>
                        </div>
                    </div> --}}
                </div>

            </div>
        </div>
        <div class="col-md-6 col-lg-12 col-xl-6">
            <div class="social_lists">
                <div class="mb-3">
                    <h4 class="heading">social</h4>
                    <div class="input-group">
                        <input type="text" name="social" id="social-search"
                            class="form-control" placeholder="Search">
                    </div>
                </div>
                @foreach($sections as $section)
                    <div class="mb-3 social-section">
                        <div class="social_wrap">
                            <h6 class="mb-2">{{ $section->name }}</h6>
                            <ul>
                                @foreach($section->inputs as $input)
                                <li class="social-item">
                                    <button type="button" class="btn btn-social"
                                    data-id="{{ $input->id }}"
                                    data-icon="{{ $input->icon }}"
                                    data-name="{{ $input->name }}"
                                    data-placeholder="{{ $input->placeholder }}"
                                    data-type="{{ $input->type }}"
                                    data-baseLink="{{ $input->base_link }}"
                                    data-label_type="{{ $input->label_type }}"
                                        @if($input->label_type === 'dropdown')
                                            data-label_dropdown_options="{{ json_encode($input->label_dropdown_options) }}"
                                        @endif >
                                        <i class="{{ $input->icon ?? '' }}"></i>
                                        <span>{{ Str::ucfirst($input->name)  }}</span>
                                    </button>
                                </li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                @endforeach
                {{-- most popular --}}
                {{-- <div class="mb-3">
                    <div class="social_wrap">
                        <h6 class="mb-2">Most Popular</h6>
                        <ul>
                            <li>
                                <button type="button" class="btn btn-social" data-social="website">
                                    <i class="fas fa-globe"></i>
                                    <span>Website</span>
                                </button>
                            </li>
                            <li>
                                <button type="button" class="btn btn-social" data-social="link">
                                    <i class="fas fa-link"></i>
                                    <span>Link</span>
                                </button>
                            </li>
                            <li>
                                <button type="button" class="btn btn-social" data-social="instagram">
                                    <i class="fab fa-instagram"></i>
                                    <span>Instagram</span>
                                </button>
                            </li>
                            <li>
                                <button type="button" class="btn btn-social" data-social="email">
                                    <i class="fas fa-envelope"></i>
                                    <span>Email</span>
                                </button>
                            </li>
                            <li>
                                <button type="button" class="btn btn-social" data-social="linkedin">
                                    <i class="fab fa-linkedin"></i>
                                    <span>LinkedIn</span>
                                </button>
                            </li>
                            <li>
                                <button type="button" class="btn btn-social" data-social="facebook">
                                    <i class="fab fa-facebook"></i>
                                    <span>Facebook</span>
                                </button>
                            </li>
                        </ul>
                    </div>
                </div> --}}

                {{-- social --}}
                {{-- <div class="mb-3">
                    <div class="social_wrap">
                        <h6 class="mb-2">Social</h6>
                        <ul>
                            <li>
                                <button type="button" class="btn btn-social" data-social="xcom">
                                    <i class="fab fa-x"></i>
                                    <span>X.com</span>
                                </button>
                            </li>
                            <li>
                                <button type="button" class="btn btn-social" data-social="facebook">
                                    <i class="fab fa-facebook"></i>
                                    <span>Facebook</span>
                                </button>
                            </li>
                            <li>
                                <button type="button" class="btn btn-social" data-social="instagram">
                                    <i class="fab fa-instagram"></i>
                                    <span>Instagram</span>
                                </button>
                            </li>
                            <li>
                                <button type="button" class="btn btn-social" data-social="snapchat">
                                    <i class="fab fa-snapchat-ghost"></i>
                                    <span>Snapchat</span>
                                </button>
                            </li>
                            <li>
                                <button type="button" class="btn btn-social" data-social="linkedin">
                                    <i class="fab fa-linkedin"></i>
                                    <span>Linkedin</span>
                                </button>
                            </li>
                            <li>
                                <button type="button" class="btn btn-social" data-social="pinterest">
                                    <i class="fab fa-pinterest"></i>
                                    <span>Pinterest</span>
                                </button>
                            </li>
                            <li>
                                <button type="button" class="btn btn-social" data-social="tiktok">
                                    <i class="fab fa-tiktok"></i>
                                    <span>TikTok</span>
                                </button>
                            </li>
                            <li>
                                <button type="button" class="btn btn-social" data-social="xing">
                                    <i class="fab fa-xing"></i>
                                    <span>Xing</span>
                                </button>
                            </li>
                        </ul>
                    </div>
                </div> --}}

                {{-- Communication --}}
                {{-- <div class="mb-3">
                    <div class="social_wrap">
                        <h6 class="mb-2">Communication</h6>
                        <ul>
                            <li>
                                <button type="button" class="btn btn-communication" data-social="whatsapp">
                                    <i class="fab fa-whatsapp"></i>
                                    <span>WhatsApp</span>
                                </button>
                            </li>
                            <li>
                                <button type="button" class="btn btn-communication" data-social="telegram">
                                    <i class="fab fa-telegram-plane"></i>
                                    <span>Telegram</span>
                                </button>
                            </li>
                            <li>
                                <button type="button" class="btn btn-communication" data-social="discord">
                                    <i class="fab fa-discord"></i>
                                    <span>Discord</span>
                                </button>
                            </li>
                            <li>
                                <button type="button" class="btn btn-communication" data-social="wechat">
                                    <i class="fab fa-weixin"></i>
                                    <span>WeChat</span>
                                </button>
                            </li>
                            <li>
                                <button type="button" class="btn btn-communication" data-social="line">
                                    <i class="fab fa-line"></i>
                                    <span>Line</span>
                                </button>
                            </li>
                            <li>
                                <button type="button" class="btn btn-communication" data-social="signal">
                                    <i class="fa-brands fa-signal-messenger"></i>
                                    <span>Signal</span>
                                </button>
                            </li>
                            <li>
                                <button type="button" class="btn btn-communication" data-social="email">
                                    <i class="fas fa-envelope"></i>
                                    <span>Email</span>
                                </button>
                            </li>
                            <li>
                                <button type="button" class="btn btn-communication" data-social="phone">
                                    <i class="fas fa-phone"></i>
                                    <span>Phone</span>
                                </button>
                            </li>
                        </ul>
                    </div>
                </div> --}}

                {{-- Conferencing --}}
                {{-- <div class="mb-3">
                    <div class="social_wrap">
                        <h6 class="mb-2">Conferencing</h6>
                        <ul>
                            <li>
                                <button type="button" class="btn btn-conferencing" data-social="zoom">
                                    <i class="fa-solid fa-video"></i>
                                    <span>Zoom</span>
                                </button>
                            </li>
                            <li>
                                <button type="button" class="btn btn-conferencing" data-social="teams">
                                    <i class="fa-solid fa-people-group"></i>
                                    <span>Teams</span>
                                </button>
                            </li>
                            <li>
                                <button type="button" class="btn btn-conferencing" data-social="meet">
                                    <i class="fa-regular fa-handshake"></i>
                                    <span>Meet</span>
                                </button>
                            </li>
                            <li>
                                <button type="button" class="btn btn-conferencing" data-social="skype">
                                    <i class="fab fa-skype"></i>
                                    <span>Skype</span>
                                </button>
                            </li>
                            <li>
                                <button type="button" class="btn btn-conferencing" data-social="webex">
                                    <i class="fa-brands fa-skype"></i>
                                    <span>Webex</span>
                                </button>
                            </li>
                        </ul>
                    </div>
                </div> --}}

                {{-- Payment --}}
                {{-- <div class="mb-3">
                    <div class="social_wrap">
                        <h6 class="mb-2">Payment</h6>
                        <ul>
                            <li>
                                <button type="button" class="btn btn-payment" data-social="venmo">
                                    <i class="fa-brands fa-vimeo-v"></i>
                                    <span>Venmo</span>
                                </button>
                            </li>
                            <li>
                                <button type="button" class="btn btn-payment" data-social="paypal">
                                    <i class="fab fa-cc-paypal"></i>
                                    <span>PayPal</span>
                                </button>
                            </li>
                            <li>
                                <button type="button" class="btn btn-payment" data-social="cashapp">
                                    <i class="fab fa-cc-apple-pay"></i>
                                    <span>Cash App</span>
                                </button>
                            </li>
                            <li>
                                <button type="button" class="btn btn-payment" data-social="zelle">
                                    <i class="fa-solid fa-z"></i>
                                    <span>Zelle</span>
                                </button>
                            </li>
                        </ul>
                    </div>
                </div> --}}


                {{-- Video --}}
                {{-- <div class="mb-3">
                    <div class="social_wrap">
                        <h6 class="mb-2">Video</h6>
                        <ul>
                            <li>
                                <button type="button" class="btn btn-conferencing" data-social="youtube">
                                    <i class="fab fa-youtube"></i>
                                    <span>YouTube</span>
                                </button>
                            </li>
                            <li>
                                <button type="button" class="btn btn-conferencing" data-social="vimeo">
                                    <i class="fab fa-vimeo-v"></i>
                                    <span>Vimeo</span>
                                </button>
                            </li>
                            <li>
                                <button type="button" class="btn btn-conferencing" data-social="tiktok">
                                    <i class="fab fa-tiktok"></i>
                                    <span>TikTok</span>
                                </button>
                            </li>
                            <li>
                                <button type="button" class="btn btn-conferencing" data-social="twitch">
                                    <i class="fab fa-twitch"></i>
                                    <span>Twitch</span>
                                </button>
                            </li>
                        </ul>
                    </div>
                </div> --}}

                {{-- Music --}}
                {{-- <div class="mb-3">
                    <div class="social_wrap">
                        <h6 class="mb-2">Music</h6>
                        <ul>
                            <li>
                                <button type="button" class="btn btn-conferencing" data-social="spotify">
                                    <i class="fab fa-spotify"></i>
                                    <span>Spotify</span>
                                </button>
                            </li>
                            <li>
                                <button type="button" class="btn btn-conferencing" data-social="applemusic">
                                    <i class="fab fa-apple"></i>
                                    <span>Apple Music</span>
                                </button>
                            </li>
                            <li>
                                <button type="button" class="btn btn-conferencing" data-social="soundcloud">
                                    <i class="fab fa-soundcloud"></i>
                                    <span>SoundCloud</span>
                                </button>
                            </li>
                        </ul>
                    </div>
                </div> --}}

                {{-- Design --}}
                {{-- <div class="mb-3">
                    <div class="social_wrap">
                        <h6 class="mb-2">Design</h6>
                        <ul>
                            <li>
                                <button type="button" class="btn btn-conferencing" data-social="behance">
                                    <i class="fab fa-behance"></i>
                                    <span>Behance</span>
                                </button>
                            </li>
                            <li>
                                <button type="button" class="btn btn-conferencing" data-social="dribbble">
                                    <i class="fab fa-dribbble"></i>
                                    <span>Dribbble</span>
                                </button>
                            </li>
                        </ul>
                    </div>
                </div> --}}

                {{-- Gaming --}}
                {{-- <div class="mb-3">
                    <div class="social_wrap">
                        <h6 class="mb-2">Gaming</h6>
                        <ul>
                            <li>
                                <button type="button" class="btn btn-conferencing" data-social="psn">
                                    <i class="fab fa-playstation"></i>
                                    <span>PSN</span>
                                </button>
                            </li>
                            <li>
                                <button type="button" class="btn btn-conferencing" data-social="xboxlive">
                                    <i class="fab fa-xbox"></i>
                                    <span>Xbox Live</span>
                                </button>
                            </li>
                            <li>
                                <button type="button" class="btn btn-conferencing" data-social="nintendo">
                                    <i class="fa-solid fa-gamepad"></i>
                                    <span>Nintendo</span>
                                </button>
                            </li>
                            <li>
                                <button type="button" class="btn btn-conferencing" data-social="twitch">
                                    <i class="fab fa-twitch"></i>
                                    <span>Twitch</span>
                                </button>
                            </li>
                        </ul>
                    </div>
                </div> --}}

                {{-- others --}}
                {{-- <div class="mb-3">
                    <div class="social_wrap">
                        <h6 class="mb-2">Other</h6>
                        <ul>
                            <li>
                                <button type="button" class="btn btn-conferencing" data-social="website">
                                    <i class="fas fa-globe"></i>
                                    <span>Website</span>
                                </button>
                            </li>
                            <li>
                                <button type="button" class="btn btn-conferencing" data-social="link">
                                    <i class="fas fa-link"></i>
                                    <span>Link</span>
                                </button>
                            </li>
                            <li>
                                <button type="button" class="btn btn-conferencing" data-social="github">
                                    <i class="fab fa-github"></i>
                                    <span>GitHub</span>
                                </button>
                            </li>
                            <li>
                                <button type="button" class="btn btn-conferencing" data-social="calendly">
                                    <i class="fas fa-calendar-alt"></i>
                                    <span>Calendly</span>
                                </button>
                            </li>
                            <li>
                                <button type="button" class="btn btn-conferencing" data-social="pdf">
                                    <i class="fas fa-file-pdf"></i>
                                    <span>PDF</span>
                                </button>
                            </li>
                            <li>
                                <button type="button" class="btn btn-conferencing" data-social="patreon">
                                    <i class="fab fa-patreon"></i>
                                    <span>Patreon</span>
                                </button>
                            </li>
                            <li>
                                <button type="button" class="btn btn-conferencing" data-social="bookings">
                                    <i class="fas fa-calendar-check"></i>
                                    <span>Bookings</span>
                                </button>
                            </li>
                            <li>
                                <button type="button" class="btn btn-conferencing" data-social="note">
                                    <i class="fas fa-sticky-note"></i>
                                    <span>Note</span>
                                </button>
                            </li>
                            <li>
                                <button type="button" class="btn btn-conferencing" data-social="yelp">
                                    <i class="fab fa-yelp"></i>
                                    <span>Yelp</span>
                                </button>
                            </li>
                            <li>
                                <button type="button" class="btn btn-conferencing" data-social="address">
                                    <i class="fas fa-map-marker-alt"></i>
                                    <span>Address</span>
                                </button>
                            </li>
                            <li>
                                <button type="button" class="btn btn-conferencing" data-social="importantdate">
                                    <i class="fas fa-calendar-day"></i>
                                    <span>Important Date</span>
                                </button>
                            </li>
                        </ul>
                    </div>
                </div> --}}

            </div>
        </div>
    </div>
</div>

