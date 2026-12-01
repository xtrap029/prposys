@extends('layouts.app')

@section('title', 'Settings')

@section('content')
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>Settings</h1>
                </div>
            </div>
        </div>
    </section>
    <section class="content">
        <div class="container-fluid">
            <form action="/settings" method="post" enctype="multipart/form-data">
                @csrf
                @foreach ($settings as $item)
                    @switch($item->type)
                            @case('LIMIT_UNLIQUIDATEDPR_AMOUNT')
                                <div class="mb-3"><b>Unliquidated Limit</b></div>
                                <div class="form-row mb-3">
                                    <div class="col-md-8">
                                        <label for="">Default unliquidated PR amount limit</label>
                                    </div>
                                    <div class="col-md-4">
                                        <input type="number" class="form-control @error('LIMIT_UNLIQUIDATEDPR_AMOUNT') is-invalid @enderror" name="LIMIT_UNLIQUIDATEDPR_AMOUNT" value="{{ $item->value }}">
                                        @include('errors.inline', ['message' => $errors->first('LIMIT_UNLIQUIDATEDPR_AMOUNT')])
                                    </div>
                                </div>
                            @break
                            @case('LIMIT_UNLIQUIDATEDPR_COUNT')
                                <div class="form-row mb-5">
                                    <div class="col-md-8">
                                        <label for="">Default unliquidated PR transactions limit</label>
                                    </div>
                                    <div class="col-md-4">
                                        <input type="number" class="form-control @error('LIMIT_UNLIQUIDATEDPR_COUNT') is-invalid @enderror" name="LIMIT_UNLIQUIDATEDPR_COUNT" value="{{ $item->value }}">
                                        @include('errors.inline', ['message' => $errors->first('LIMIT_UNLIQUIDATEDPR_COUNT')])
                                    </div>
                                </div>
                            @break
                            {{-- @case('LIMIT_EDIT_GENPR_USER_2')
                                <hr>
                                <div class="mb-3"><b>User Changes Limit</b></div>
                                <div class="form-row mb-3">
                                    <div class="col-sm-6 col-md-4">
                                        <label for="">Generate PR edit limit</label>
                                    </div>
                                    <div class="col-6 col-sm-3 col-md-4 text-right pr-md-5 align-self-end">
                                        <label for="">{{ $role_2->name}}</label>
                                    </div>
                                    <div class="col-6 col-sm-3 col-md-4">
                                        <input type="number" class="form-control @error('LIMIT_EDIT_GENPR_USER_2') is-invalid @enderror" name="LIMIT_EDIT_GENPR_USER_2" value="{{ $item->value }}">
                                        @include('errors.inline', ['message' => $errors->first('LIMIT_EDIT_GENPR_USER_2')])
                                    </div>
                                </div>
                            @break
                            @case('LIMIT_EDIT_GENPR_USER_3')
                                <div class="form-row mb-3">
                                    <div class="offset-sm-6 offset-md-4 col-6 col-sm-3 col-md-4 text-right pr-md-5 align-self-end">
                                        <label for="">{{ $role_3->name}}</label>
                                    </div>
                                    <div class="col-6 col-sm-3 col-md-4">
                                        <input type="number" class="form-control @error('LIMIT_EDIT_GENPR_USER_3') is-invalid @enderror" name="LIMIT_EDIT_GENPR_USER_3" value="{{ $item->value }}">
                                        @include('errors.inline', ['message' => $errors->first('LIMIT_EDIT_GENPR_USER_3')])
                                    </div>
                                </div>
                            @break
                            @case('LIMIT_EDIT_PRPOFORM_USER_2')
                                <div class="form-row mb-3">
                                    <div class="col-sm-6 col-md-4">
                                        <label for="">PR/PO Form edit limit</label>
                                    </div>
                                    <div class="col-6 col-sm-3 col-md-4 text-right pr-md-5 align-self-end">
                                        <label for="">{{ $role_2->name}}</label>
                                    </div>
                                    <div class="col-6 col-sm-3 col-md-4">
                                        <input type="number" class="form-control @error('LIMIT_EDIT_PRPOFORM_USER_2') is-invalid @enderror" name="LIMIT_EDIT_PRPOFORM_USER_2" value="{{ $item->value }}">
                                        @include('errors.inline', ['message' => $errors->first('LIMIT_EDIT_PRPOFORM_USER_2')])
                                    </div>
                                </div>
                            @break
                            @case('LIMIT_EDIT_PRPOFORM_USER_3')
                                <div class="form-row mb-3">
                                    <div class="offset-sm-6 offset-md-4 col-6 col-sm-3 col-md-4 text-right pr-md-5 align-self-end">
                                        <label for="">{{ $role_3->name}}</label>
                                    </div>
                                    <div class="col-6 col-sm-3 col-md-4">
                                        <input type="number" class="form-control @error('LIMIT_EDIT_PRPOFORM_USER_3') is-invalid @enderror" name="LIMIT_EDIT_PRPOFORM_USER_3" value="{{ $item->value }}">
                                        @include('errors.inline', ['message' => $errors->first('LIMIT_EDIT_PRPOFORM_USER_3')])
                                    </div>
                                </div>
                            @break
                            @case('LIMIT_EDIT_LIQFORM_USER_2')
                                <div class="form-row mb-3">
                                    <div class="col-sm-6 col-md-4">
                                        <label for="">Liquidation Form edit limit</label>
                                    </div>
                                    <div class="col-6 col-sm-3 col-md-4 text-right pr-md-5 align-self-end">
                                        <label for="">{{ $role_2->name}}</label>
                                    </div>
                                    <div class="col-6 col-sm-3 col-md-4">
                                        <input type="number" class="form-control @error('LIMIT_EDIT_LIQFORM_USER_2') is-invalid @enderror" name="LIMIT_EDIT_LIQFORM_USER_2" value="{{ $item->value }}">
                                        @include('errors.inline', ['message' => $errors->first('LIMIT_EDIT_LIQFORM_USER_2')])
                                    </div>
                                </div>
                            @break
                            @case('LIMIT_EDIT_LIQFORM_USER_3')
                                <div class="form-row mb-3">
                                    <div class="offset-sm-6 offset-md-4 col-6 col-sm-3 col-md-4 text-right pr-md-5 align-self-end">
                                        <label for="">{{ $role_3->name}}</label>
                                    </div>
                                    <div class="col-6 col-sm-3 col-md-4">
                                        <input type="number" class="form-control @error('LIMIT_EDIT_LIQFORM_USER_3') is-invalid @enderror" name="LIMIT_EDIT_LIQFORM_USER_3" value="{{ $item->value }}">
                                        @include('errors.inline', ['message' => $errors->first('LIMIT_EDIT_LIQFORM_USER_3')])
                                    </div>
                                </div>
                            @break
                            @case('LIMIT_EDIT_DEPOSIT_USER_2')
                                <div class="form-row mb-3 d-none">
                                    <div class="col-md-4">
                                        <label for="">Deposit edit limit</label>
                                    </div>
                                    <div class="col-md-4 text-right pr-md-5 align-self-end">
                                        <label for="">{{ $role_2->name}}</label>
                                    </div>
                                    <div class="col-md-4">
                                        <input type="number" class="form-control @error('LIMIT_EDIT_DEPOSIT_USER_2') is-invalid @enderror" name="LIMIT_EDIT_DEPOSIT_USER_2" value="{{ $item->value }}">
                                        @include('errors.inline', ['message' => $errors->first('LIMIT_EDIT_DEPOSIT_USER_2')])
                                    </div>
                                </div>
                            @break --}}
                            @case('AUTHORIZED_BY')
                                <hr>
                                <div class="form-row mb-3">
                                    <div class="col-sm-6 col-md-4">
                                        <label for="">Final Authorized</label>
                                    </div>
                                    <div class="col-6 col-sm-3 col-md-4 text-right pr-md-5 align-self-end">
                                        <label for="">Label</label>
                                    </div>
                                    <div class="col-6 col-sm-3 col-md-4">
                                        <select name="AUTHORIZED_BY" class="form-control @error('AUTHORIZED_BY') is-invalid @enderror">
                                            @foreach ($users as $user)
                                                <option value="{{ $user->id }}" {{ $user->id == $item->value ? 'selected' : '' }}>{{ $user->name }}</option>
                                            @endforeach
                                        </select>
                                        @include('errors.inline', ['message' => $errors->first('AUTHORIZED_BY')])
                                    </div>
                                </div>
                            @break    
                            @case('SEQUENCE_ISSUED_NOTIFY_DAYS')
                                <hr>
                                <div class="form-row mb-3">
                                    <div class="col-sm-6 col-md-4">
                                        <label for="">Notification: Due Approaching</label>
                                    </div>
                                    <div class="col-6 col-sm-3 col-md-4 text-right pr-md-5 align-self-end">
                                        <label for="">Days</label>
                                    </div>
                                    <div class="col-6 col-sm-3 col-md-4">
                                        <input type="number" class="form-control @error('SEQUENCE_ISSUED_NOTIFY_DAYS') is-invalid @enderror" name="SEQUENCE_ISSUED_NOTIFY_DAYS" step="1" min="1" value="{{ $item->value }}">
                                        @include('errors.inline', ['message' => $errors->first('SEQUENCE_ISSUED_NOTIFY_DAYS')])
                                    </div>
                                </div>
                            @break   
                            @case('SEQUENCE_ISSUED_NOTIFY_DAYS_2')
                                <div class="form-row mb-3">
                                    <div class="col-sm-6 col-md-4">
                                        <label for="">Notification: Past Due</label>
                                    </div>
                                    <div class="col-6 col-sm-3 col-md-4 text-right pr-md-5 align-self-end">
                                        <label for="">Days</label>
                                    </div>
                                    <div class="col-6 col-sm-3 col-md-4">
                                        <input type="number" class="form-control @error('SEQUENCE_ISSUED_NOTIFY_DAYS_2') is-invalid @enderror" name="SEQUENCE_ISSUED_NOTIFY_DAYS_2" step="1" min="1" value="{{ $item->value }}">
                                        @include('errors.inline', ['message' => $errors->first('SEQUENCE_ISSUED_NOTIFY_DAYS_2')])
                                    </div>
                                </div>
                            @break     
                            @case('SEQUENCE_ISSUED_NOTIFY_CC')
                                <div class="form-row mb-3">
                                    <div class="col-sm-6 col-md-4">
                                        <label for="">Notification: CC</label>
                                    </div>
                                    <div class="col-6 col-sm-3 col-md-4 text-right pr-md-5 align-self-end">
                                        <label for="">Separate with semicolon(;)</label>
                                    </div>
                                    <div class="col-6 col-sm-3 col-md-4">
                                        <input type="text" class="form-control @error('SEQUENCE_ISSUED_NOTIFY_CC') is-invalid @enderror" name="SEQUENCE_ISSUED_NOTIFY_CC" value="{{ $item->value }}">
                                        @include('errors.inline', ['message' => $errors->first('SEQUENCE_ISSUED_NOTIFY_CC')])
                                    </div>
                                </div>
                            @break
                            @case('SEQUENCE_ISSUED_ATTACHMENT_KEY_DAYS')
                                <hr>
                                <div class="form-row mb-3">
                                    <div class="col-sm-6 col-md-4">
                                        <label for="">Vendor Attachment Key Expiry</label>
                                    </div>
                                    <div class="col-6 col-sm-3 col-md-4 text-right pr-md-5 align-self-end">
                                        <label for="">Days</label>
                                    </div>
                                    <div class="col-6 col-sm-3 col-md-4">
                                        <input type="number" class="form-control @error('SEQUENCE_ISSUED_ATTACHMENT_KEY_DAYS') is-invalid @enderror" name="SEQUENCE_ISSUED_ATTACHMENT_KEY_DAYS" step="1" min="1" value="{{ $item->value }}">
                                        @include('errors.inline', ['message' => $errors->first('SEQUENCE_ISSUED_ATTACHMENT_KEY_DAYS')])
                                    </div>
                                </div>
                            @break
                            @case('MAX_T_FILE')
                                <hr>
                                <div class="form-row mb-3">
                                    <div class="col-sm-6 col-md-4">
                                        <label for="">Transaction: File Attachment/s</label>
                                    </div>
                                    <div class="col-6 col-sm-3 col-md-4 text-right pr-md-5 align-self-end">
                                        <label for="">Max (mb)</label>
                                    </div>
                                    <div class="col-6 col-sm-3 col-md-4">
                                        <input type="number" class="form-control @error('MAX_T_FILE') is-invalid @enderror" name="MAX_T_FILE" value="{{ $item->value/1024 }}">
                                        @include('errors.inline', ['message' => $errors->first('MAX_T_FILE')])
                                    </div>
                                </div>
                            @break
                            @case('MAX_TF_REIMBURSEMENT')
                                <div class="form-row mb-3">
                                    <div class="col-sm-6 col-md-4">
                                        <label for="">Transaction Form: Reimbursement Attachment/s</label>
                                    </div>
                                    <div class="col-6 col-sm-3 col-md-4 text-right pr-md-5 align-self-end">
                                        <label for="">Max (mb)</label>
                                    </div>
                                    <div class="col-6 col-sm-3 col-md-4">
                                        <input type="number" class="form-control @error('MAX_TF_REIMBURSEMENT') is-invalid @enderror" name="MAX_TF_REIMBURSEMENT" value="{{ $item->value/1024 }}">
                                        @include('errors.inline', ['message' => $errors->first('MAX_TF_REIMBURSEMENT')])
                                    </div>
                                </div>
                            @break
                            @case('MAX_TF_ISSUE')
                                <div class="form-row mb-3">
                                    <div class="col-sm-6 col-md-4">
                                        <label for="">Transaction Form: Issue Payment Attachment</label>
                                    </div>
                                    <div class="col-6 col-sm-3 col-md-4 text-right pr-md-5 align-self-end">
                                        <label for="">Max (mb)</label>
                                    </div>
                                    <div class="col-6 col-sm-3 col-md-4">
                                        <input type="number" class="form-control @error('MAX_TF_ISSUE') is-invalid @enderror" name="MAX_TF_ISSUE" value="{{ $item->value/1024 }}">
                                        @include('errors.inline', ['message' => $errors->first('MAX_TF_ISSUE')])
                                    </div>
                                </div>
                            @break
                            @case('MAX_TL_FILE')
                                <div class="form-row mb-3">
                                    <div class="col-sm-6 col-md-4">
                                        <label for="">Transaction Liquidation: File Attachment/s</label>
                                    </div>
                                    <div class="col-6 col-sm-3 col-md-4 text-right pr-md-5 align-self-end">
                                        <label for="">Max (mb)</label>
                                    </div>
                                    <div class="col-6 col-sm-3 col-md-4">
                                        <input type="number" class="form-control @error('MAX_TL_FILE') is-invalid @enderror" name="MAX_TL_FILE" value="{{ $item->value/1024 }}">
                                        @include('errors.inline', ['message' => $errors->first('MAX_TL_FILE')])
                                    </div>
                                </div>
                            @break
                            @case('MAX_TL_DEPOSIT')
                                <div class="form-row mb-3">
                                    <div class="col-sm-6 col-md-4">
                                        <label for="">Transaction Liquidation: Deposit Slip Attachment</label>
                                    </div>
                                    <div class="col-6 col-sm-3 col-md-4 text-right pr-md-5 align-self-end">
                                        <label for="">Max (mb)</label>
                                    </div>
                                    <div class="col-6 col-sm-3 col-md-4">
                                        <input type="number" class="form-control @error('MAX_TL_DEPOSIT') is-invalid @enderror" name="MAX_TL_DEPOSIT" value="{{ $item->value/1024 }}">
                                        @include('errors.inline', ['message' => $errors->first('MAX_TL_DEPOSIT')])
                                    </div>
                                </div>
                            @break
                            @case('MAX_VENDOR')
                                <div class="form-row mb-3">
                                    <div class="col-sm-6 col-md-4">
                                        <label for="">Transaction Vendor: 2303 Attachment</label>
                                    </div>
                                    <div class="col-6 col-sm-3 col-md-4 text-right pr-md-5 align-self-end">
                                        <label for="">Max (mb)</label>
                                    </div>
                                    <div class="col-6 col-sm-3 col-md-4">
                                        <input type="number" class="form-control @error('MAX_VENDOR') is-invalid @enderror" name="MAX_VENDOR" value="{{ $item->value/1024 }}">
                                        @include('errors.inline', ['message' => $errors->first('MAX_VENDOR')])
                                    </div>
                                </div>
                            @break
                            @case('DEFAULT_PURPOSE_TB')
                                <hr>
                                <div class="form-row mb-3">
                                    <div class="col-sm-6 col-md-4">
                                        <label for="">Auto-gen. Default Purpose</label>
                                        <small class="d-block text-muted">Purpose of the auto-generated transaction. Leave blank to copy from the source transaction.</small>
                                    </div>
                                    <div class="col-6 col-sm-3 col-md-4 text-right pr-md-5 align-self-end">
                                        <label for="">TDSA Bill</label>
                                    </div>
                                    <div class="col-6 col-sm-3 col-md-4 align-self-end">
                                        <select name="DEFAULT_PURPOSE_TB" class="form-control @error('DEFAULT_PURPOSE_TB') is-invalid @enderror">
                                            <option value="">- Copy from source -</option>
                                            @foreach ($purpose_options as $option)
                                                <option value="{{ $option->id }}" {{ $option->id == old('DEFAULT_PURPOSE_TB', $item->value) ? 'selected' : '' }}>{{ $option->code.' - '.$option->name }}</option>
                                            @endforeach
                                        </select>
                                        @include('errors.inline', ['message' => $errors->first('DEFAULT_PURPOSE_TB')])
                                    </div>
                                </div>
                            @break
                            @case('DEFAULT_PURPOSE_AB')
                                <div class="form-row mb-3">
                                    <div class="col-sm-6 col-md-4">

                                    </div>
                                    <div class="col-6 col-sm-3 col-md-4 text-right pr-md-5 align-self-end">
                                        <label for="">AEC Bill</label>
                                    </div>
                                    <div class="col-6 col-sm-3 col-md-4">
                                        <select name="DEFAULT_PURPOSE_AB" class="form-control @error('DEFAULT_PURPOSE_AB') is-invalid @enderror">
                                            <option value="">- Copy from source -</option>
                                            @foreach ($purpose_options as $option)
                                                <option value="{{ $option->id }}" {{ $option->id == old('DEFAULT_PURPOSE_AB', $item->value) ? 'selected' : '' }}>{{ $option->code.' - '.$option->name }}</option>
                                            @endforeach
                                        </select>
                                        @include('errors.inline', ['message' => $errors->first('DEFAULT_PURPOSE_AB')])
                                    </div>
                                </div>
                            @break
                            @case('DEFAULT_PURPOSE_AA')
                                <div class="form-row mb-3">
                                    <div class="col-sm-6 col-md-4">

                                    </div>
                                    <div class="col-6 col-sm-3 col-md-4 text-right pr-md-5 align-self-end">
                                        <label for="">Affiliate Advances</label>
                                    </div>
                                    <div class="col-6 col-sm-3 col-md-4">
                                        <select name="DEFAULT_PURPOSE_AA" class="form-control @error('DEFAULT_PURPOSE_AA') is-invalid @enderror">
                                            <option value="">- Copy from source -</option>
                                            @foreach ($purpose_options as $option)
                                                <option value="{{ $option->id }}" {{ $option->id == old('DEFAULT_PURPOSE_AA', $item->value) ? 'selected' : '' }}>{{ $option->code.' - '.$option->name }}</option>
                                            @endforeach
                                        </select>
                                        @include('errors.inline', ['message' => $errors->first('DEFAULT_PURPOSE_AA')])
                                    </div>
                                </div>
                            @break
                            @default
                    @endswitch            
                @endforeach
                <div class="py-5 text-right">
                    <input type="submit" class="btn btn-primary" value="Save"> 
                </div>
            </form>
        </div>
    </section>
@endsection