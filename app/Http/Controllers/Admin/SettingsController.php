<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\PurposeOption;
use App\Role;
use App\Settings;
use App\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SettingsController extends Controller {

    public function index() {
        return view('pages.admin.settings.index')->with([
            'settings' => Settings::get(),
            'role_2' => Role::where('id', 2)->first(),
            'role_3' => Role::where('id', 3)->first(),
            'users' => User::whereNotNull('role_id')->orderBy('name', 'asc')->get(),
            'purpose_options' => PurposeOption::orderBy('code', 'asc')->get()
        ]);
    }

    public function update(Request $request) {
        $data = $request->validate([
            'LIMIT_UNLIQUIDATEDPR_AMOUNT' => ['required', 'integer'],
            'LIMIT_UNLIQUIDATEDPR_COUNT' => ['required', 'integer'],
            // 'LIMIT_EDIT_GENPR_USER_2' => ['required', 'integer'],
            // 'LIMIT_EDIT_GENPR_USER_3' => ['required', 'integer'],
            // 'LIMIT_EDIT_PRPOFORM_USER_2' => ['required', 'integer'],
            // 'LIMIT_EDIT_PRPOFORM_USER_3' => ['required', 'integer'],
            // 'LIMIT_EDIT_LIQFORM_USER_2' => ['required', 'integer'],
            // 'LIMIT_EDIT_LIQFORM_USER_3' => ['required', 'integer'],
            // 'LIMIT_EDIT_DEPOSIT_USER_2' => ['required', 'integer'],

            'AUTHORIZED_BY' => ['required', 'exists:users,id'],
            'SEQUENCE_ISSUED_NOTIFY_DAYS' => ['required', 'integer'],
            'SEQUENCE_ISSUED_NOTIFY_DAYS_2' => ['required', 'integer'],
            'SEQUENCE_ISSUED_NOTIFY_CC' => [],
            'SEQUENCE_ISSUED_ATTACHMENT_KEY_DAYS' => ['required', 'integer', 'min:1'],

            'MAX_T_FILE' => ['required', 'integer'],
            'MAX_TF_REIMBURSEMENT' => ['required', 'integer'],
            'MAX_TF_ISSUE' => ['required', 'integer'],
            'MAX_TL_FILE' => ['required', 'integer'],
            'MAX_TL_DEPOSIT' => ['required', 'integer'],
            'MAX_VENDOR' => ['required', 'integer'],

            'DEFAULT_PURPOSE_TB' => ['nullable', 'exists:purpose_options,id'],
            'DEFAULT_PURPOSE_AB' => ['nullable', 'exists:purpose_options,id'],
            'DEFAULT_PURPOSE_AA' => ['nullable', 'exists:purpose_options,id'],
        ]);

        $cc_emails = [];
        foreach (explode(';', $data['SEQUENCE_ISSUED_NOTIFY_CC']) as $key => $value) {
            $no_space = str_replace(' ', '', $value);
            if (filter_var($no_space, FILTER_VALIDATE_EMAIL)) {
                $cc_emails[] = $no_space;
            }
        }

        $data['SEQUENCE_ISSUED_NOTIFY_CC'] = implode(';', $cc_emails);

        foreach ($data as $key => $value) {
            if (in_array($key, [
                "MAX_T_FILE",
                "MAX_TF_REIMBURSEMENT",
                "MAX_TF_ISSUE",
                "MAX_TL_FILE",
                "MAX_TL_DEPOSIT",
                "MAX_VENDOR"
            ])) {
                $value = $value*1024;
            }
            // settings.value is not nullable, store blank instead
            $value = $value ?? '';
            $settings = Settings::where('type', $key)->first();
            $settings->update(['value' => $value]);
        }

        return redirect('/settings')->with('success', 'Settings'.__('messages.edit_success'));
    }
}
