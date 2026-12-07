{{-- Invisible anti-spam fields (see App\Support\SpamGuard). People never see or fill them. --}}
<div style="position:absolute; left:-10000px; top:auto; width:1px; height:1px; overflow:hidden;" aria-hidden="true">
    <label for="{{ \App\Support\SpamGuard::HONEYPOT }}-field">Ne pas remplir</label>
    <input type="text" id="{{ \App\Support\SpamGuard::HONEYPOT }}-field" name="{{ \App\Support\SpamGuard::HONEYPOT }}" value="" tabindex="-1" autocomplete="off">
</div>
<input type="hidden" name="{{ \App\Support\SpamGuard::STAMP }}" value="{{ \App\Support\SpamGuard::stamp() }}">
