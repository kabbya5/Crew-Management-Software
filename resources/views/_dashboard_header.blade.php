<div class="portalnav">
    <a href="{{ route('home') }}"
       class="btn {{ ($active_class ?? '') == 'dashboard' ? 'active' : '' }}">
        Dashboard
    </a>

    @if($crew)

    <a href="{{ route('crew.document.view', $crew->id) }}"
       class="btn {{ ($active_class ?? '') == 'documents' ? 'active' : '' }}">
        Documents
    </a>

    <a href="{{ route('crew.sea.service.view', $crew->id) }}"
       class="btn {{ ($active_class ?? '') == 'sea_service' ? 'active' : '' }}">
        Sea Service
    </a>

    <a href="{{ route('crew.stcw.view', $crew->id) }}"
       class="btn {{ ($active_class ?? '') == 'stcw' ? 'active' : '' }}">
        STCW
    </a>

    <a href="{{ route('crew.contact.view', $crew->id) }}"
       class="btn {{ ($active_class ?? '') == 'contact' ? 'active' : '' }}">
        Contact
    </a>

    <a href="{{route('crew.applicatioins', $crew->id)}}" class="btn {{ ($active_class ?? '') == 'application' ? 'active' : '' }}"> My Applications </a>

    <a href="{{ route('crew.update.history', $crew->id) }}" class="btn {{ ($active_class ?? '') == 'history' ? 'active' : '' }}">
        Update History
    </a>

    

    <a href="{{ route('crews.correction', $crew->id) }}"
       class="btn {{ ($active_class ?? '') == 'correction' ? 'active' : '' }}">
        Correction Request
    </a>
    @endif

    <a href="{{ route('account') }}"
       class="btn {{ ($active_class ?? '') == 'account' ? 'active' : '' }}">
        My Account
    </a>
</div>