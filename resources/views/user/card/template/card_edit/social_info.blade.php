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


                @php
                    //  $fieldsData = session('fields', $card->vcardSocials);
                    // Retrieve session data if available
                    $fieldsData = session('fields', []);
                    print_r($fieldsData);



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
                                                placeholder="Enter {{ $name }} URL" value="{{ $url }}" data-database_id="{{$field->id}}" data-id="{{$id}}" data-name={{$name}} {{ $item->base_link ? 'data-base_url='.$item->base_link : '' }}>

                                        @elseif ($item->type == 'phone')
                                            <input type="text" name="{{ $name }}_{{$fieldCounter}}" id="input_{{$item->type}}_{{$fieldCounter}}" class="form-control {{$item->type}} social_input_{{$fieldCounter}} social-input {{$item->type}} input_value_{{$fieldCounter}}"
                                                placeholder="Enter {{ $name }}" value="{{ $countryCode }}{{ $url }}" data-countryCode="{{ $countryCode }}" data-database_id="{{$field->id}}" data-id="{{$id}}" data-name={{$name}}>
                                            <input type="hidden" name="{{ $name }}_country_code_{{$fieldCounter}}" class="country-code input_value_{{$fieldCounter}}" value="{{ $countryCode }}"  data-name={{ $name }}>

                                        @elseif($item->type == 'pdf')
                                            <input type="file" name="{{ $name }}_{{$fieldCounter}}" id="input_{{$item->type}}_{{$fieldCounter}}" class="form-control {{$item->type}} social-input input_value_{{$fieldCounter}}" accept=".pdf" data-database_id="{{$field->id}}" data-id="{{$id}}" data-name={{$name}}>

                                        @elseif($item->type == 'date')
                                            <input type="text" name="{{ $name }}_{{$fieldCounter}}" id="input_{{$item->type}}_{{$fieldCounter}}" class="form-control {{$item->type}} social-input input_value_{{$fieldCounter}} datetime-picker" value="{{ $url }}"
                                                data-database_id="{{$field->id}}" data-id="{{$id}}" data-name={{$name}}>

                                        @elseif($item->type == 'username' || $item->type == 'email')
                                            <input type="text" name="{{ $name }}_{{$fieldCounter}}" id="input_{{$item->type}}_{{$fieldCounter}}" class="form-control {{$item->type}} social_input_{{$fieldCounter}} social-input input_value_{{$fieldCounter}}"
                                                placeholder="Enter {{ $name }}" value="{{ $url }}" data-database_id="{{$field->id}}" data-id="{{$id}}" data-name={{$name}} {{ $item->base_link ? 'data-base_url='.$item->base_link : '' }}>

                                        @elseif($item->type == 'address' || $item->type == 'note')
                                            <textarea name="{{ $name }}_{{$fieldCounter}}" id="input_{{$item->type}}_{{$fieldCounter}}" class="form-control {{$item->type}} social-input input_value_{{$fieldCounter}}"
                                                    placeholder="Enter {{ $name }}" rows="3" data-database_id="{{$field->id}}" data-id="{{$id}}" data-name={{$name}}>{{ $url }}</textarea>

                                        @else
                                            <input type="text" name="{{ $name }}_{{$fieldCounter}}" id="input_{{$item->type}}_{{$fieldCounter}}" class="form-control {{$item->type}} social_input_{{$fieldCounter}} social-input {{$item->type}} input_value_{{$fieldCounter}}"
                                                placeholder="Enter {{ $name }}" value="{{ $url }}" data-database_id="{{$field->id}}" data-id="{{$id}}" data-name={{$name}}>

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
                                        <select id="lable_{{$fieldCounter}}" name="label_{{$fieldCounter}}" class="form-control display_dropdown display_dropdown_{{$fieldCounter}}" data-database_id="{{$field->id}}" data-fieldcounter="{{$fieldCounter}}">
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
                                                class="form-control  display_text display_text_{{ $fieldCounter }}" placeholder="Display Text" value="{{ $displayText }}" data-database_id="{{$field->id}}" data-fieldcounter={{ $fieldCounter }}>
                                        </div>
                                    </div>
                                @endif
                            </div>
                        </div>
                    @endforeach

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


            </div>
        </div>
    </div>
</div>

