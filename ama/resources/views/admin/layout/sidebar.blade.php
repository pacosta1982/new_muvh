@php
    $roles = Auth::user()->getRoleNames();
@endphp



<div class="sidebar">
    <nav class="sidebar-nav">
        <ul class="nav">
            <li class="nav-title">{{ trans('brackets/admin-ui::admin.sidebar.content') }}</li>

            @if($roles->contains('coop') || $roles->contains('atc'))
            <li class="nav-item"><a class="nav-link" href="{{ url('admin/applicants') }}"><i class="nav-icon fa fa-plus-circle"></i> {{ trans('admin.applicant.title') }}</a></li>
            <li class="nav-item"><a class="nav-link" href="{{ url('admin/applicants/processed') }}"><i class="nav-icon fa fa-plus-circle"></i> {{ trans('admin.applicant-processed.title') }}</a></li>
            @endif
            @if($roles->contains('ama'))
                    
            
            
            <li class="nav-item nav-dropdown">
                <a class="nav-link nav-dropdown-toggle" href="#">
                    <i class="nav-icon fa fa-cogs"></i> {{ trans('admin.sidebar.settings.applicants') }}
                </a>
                <ul class="nav-dropdown-items">

                    <li class="nav-item"><a class="nav-link" href="{{ url('admin/applicants') }}"><i class="nav-icon fa fa-globe"></i> {{ trans('admin.applicants.online') }}</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ url('admin/applicants/assignedcoop') }}"><i class="nav-icon fa fa-money"></i> {{ trans('admin.applicants.assignedcoop') }}</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ url('admin/applicants/assignedatc') }}"><i class="nav-icon fa fa-globe"></i> {{ trans('admin.applicants.assignedatc') }}</a></li >
                    <li class="nav-item"><a class="nav-link" href="{{ url('admin/applicants/migrated') }}"><i class="nav-icon fa fa-globe"></i> {{ trans('admin.applicants.migrated') }}</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ url('admin/applicants/processed') }}"><i class="nav-icon fa fa-window-close"></i>{{ trans('admin.applicant.qualified') }}</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ url('trace') }}"><i class="nav-icon fa fa-window-close"></i>{{ trans('admin.applicant.qualified') }}</a></li>
                </ul>
            </li>
            <li class="nav-item nav-dropdown">
                <a class="nav-link nav-dropdown-toggle" href="#">
                    <i class="nav-icon fa fa-cogs"></i> {{ trans('admin.sidebar.settings.record') }}
                </a>
                <ul class="nav-dropdown-items">

                    <li class="nav-item"><a class="nav-link" href="{{ url('admin/applicants/recordnumber') }}"><i class="nav-icon fa fa-list"></i> {{ trans('admin.applicants.recordnumber') }}</a></li>
      
                </ul>
            </li>
            
            
            
            @endif
           {{-- Do not delete me :) I'm used for auto-generation menu items --}}

          {{--Report--}}
          @if($roles->contains('coop'))
          <li class="nav-title">{{ trans('admin.sidebar.reports') }}</li>
          <li class="nav-item nav-dropdown">
              <a class="nav-link nav-dropdown-toggle" href="#">
                  <i class="nav-icon fa fa-file-text"></i> {{ trans('admin.sidebar.general') }}
              </a>
              <ul class="nav-dropdown-items">
                <li class="nav-item"><a class="nav-link" href="{{ url('admin/reports/applicants-coop-status?type_report=coop') }}">{{ trans('admin.reports.actions.applicants-coop-status') }}</a></li>


              </ul>
          </li>
          @endif
          @if($roles->contains('atc'))
          <li class="nav-title">{{ trans('admin.sidebar.reports') }}</li>
          <li class="nav-item nav-dropdown">
              <a class="nav-link nav-dropdown-toggle" href="#">
                  <i class="nav-icon fa fa-file-text"></i> {{ trans('admin.sidebar.general') }}
              </a>
              <ul class="nav-dropdown-items">
                <li class="nav-item"><a class="nav-link" href="{{ url('admin/reports/applicants-coop-status?type_report=atc') }}">{{ trans('admin.reports.actions.applicants-coop-status') }}</a></li>


              </ul>
          </li>
          @endif
          {{-- end Report  --}}
            @if($roles->contains('ama'))

            <li class="nav-title">{{ trans('admin.sidebar.reports') }}</li>
            <li class="nav-item nav-dropdown">
                <a class="nav-link nav-dropdown-toggle" href="#">
                    <i class="nav-icon fa fa-file-text"></i> {{ trans('admin.sidebar.general') }}
                </a>
                <ul class="nav-dropdown-items">

                    <li class="nav-item"><a class="nav-link" href="{{ url('admin/reports/applicants-by-resolution') }}">{{ trans('admin.reports.actions.applicants-by-resolution') }}</a></li>
                  <li class="nav-item"><a class="nav-link" href="{{ url('admin/reports/applicants-by-resolution-social') }}">{{ trans('admin.reports.actions.applicants-by-resolution-social') }}</a></li>
                  <li class="nav-item"><a class="nav-link" href="{{ url('admin/reports/applicants-by-coop') }}">{{ trans('admin.reports.actions.applicants-by-coop') }}</a></li>

                </ul>
            </li>

            <li class="nav-title">{{ trans('brackets/admin-ui::admin.sidebar.settings') }}</li>
            <li class="nav-item nav-dropdown">
                <a class="nav-link nav-dropdown-toggle" href="#">
                    <i class="nav-icon fa fa-cogs"></i> {{ trans('admin.sidebar.settings.general') }}
                </a>
                <ul class="nav-dropdown-items">

                    <li class="nav-item"><a class="nav-link" href="{{ url('admin/construction-entities') }}"><i class="nav-icon fa fa-truck"></i> {{ trans('admin.construction-entity.title') }}</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ url('admin/financial-entities') }}"><i class="nav-icon fa fa-money"></i> {{ trans('admin.financial-entity.title') }}</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ url('admin/states') }}"><i class="nav-icon fa fa-globe"></i> {{ trans('admin.state.title') }}</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ url('admin/cities') }}"><i class="nav-icon fa fa-building"></i> {{ trans('admin.city.title') }}</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ url('admin/contact-methods') }}"><i class="nav-icon fa fa-compress"></i> {{ trans('admin.contact-method.title') }}</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ url('admin/disabilities') }}"><i class="nav-icon fa fa-wheelchair"></i> {{ trans('admin.disability.title') }}</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ url('admin/diseases') }}"><i class="nav-icon fa fa-medkit"></i> {{ trans('admin.disease.title') }}</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ url('admin/document-types') }}"><i class="nav-icon icon-flag"></i> {{ trans('admin.document-type.title') }}</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ url('admin/education-levels') }}"><i class="nav-icon fa fa-book"></i> {{ trans('admin.education-level.title') }}</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ url('admin/applicant-relationships') }}"><i class="nav-icon fa fa-retweet"></i> {{ trans('admin.applicant-relationship.title') }}</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ url('admin/statuses') }}"><i class="nav-icon fa fa-sitemap"></i> {{ trans('admin.status.title') }}</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ url('admin/questionnaire-types') }}"><i class="nav-icon fa fa-file"></i> {{ trans('admin.questionnaire-type.title') }}</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ url('admin/questionnaire-templates') }}"><i class="nav-icon fa fa-file-text"></i> {{ trans('admin.questionnaire-template.title') }}</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ url('admin/translations') }}"><i class="nav-icon icon-location-pin"></i> {{ __('Translations') }}</a></li>

                </ul>
            </li>
            @endif

            @if($roles->contains('ama'))
            <li class="nav-title">{{ trans('brackets/admin-ui::admin.sidebar.access') }}</li>
            <li class="nav-item"><a class="nav-link" href="{{ url('admin/admin-users') }}"><i class="nav-icon icon-user"></i> {{ __('Manage access') }}</a></li>
            @endif

            {{-- Do not delete me :) I'm also used for auto-generation menu items --}}
            {{--<li class="nav-item"><a class="nav-link" href="{{ url('admin/configuration') }}"><i class="nav-icon icon-settings"></i> {{ __('Configuration') }}</a></li>--}}
        </ul>
    </nav>
    <button class="sidebar-minimizer brand-minimizer" type="button"></button>
</div>
