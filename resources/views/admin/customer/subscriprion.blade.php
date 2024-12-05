
<h4>{{__('main.subscription_for')}}: {{ $user->name }} {{ $user?->last_name }}({{$user->id}})</h4>
<p>{{__('main.current_plan')}}: {{ $user->userPlan->title ?? 'No Plan Assigned' }}</p>
<form action="{{route('admin.customer.assign.plan')}}" method="POST">
    @csrf
    <input type="hidden" name='user_id' value="{{$user->id}}">
    <!-- Dropdown for Subscription Plan -->
    <div class="mb-3">
        <label for="plan_id" class="form-label">{{__('main.select_plan')}} <span class="text-danger">*</span></label>
        <select name="plan_id" id="plan_id" class="form-control" required>
            <option value="" disabled selected>{{__('main.select_plan')}}</option>
            @foreach ($plans as $plan)
                <option value="{{ $plan->id }}"  data-duration="{{ $plan->duration }}">
                    {{ $plan->name }} ({{$plan->frequency == '1' ? 'Monthly' : 'Yearly'}})
                </option>
            @endforeach
        </select>
    </div>
    <!-- Input field for Plan Duration -->
    <div class="mb-3" id="plan-duration-container" style="display: none;">
        <label for="plan_duration" class="form-label">{{__('main.plan_duration')}} ({{__('main.in_days')}}) <span class="text-danger">*</span>
        </label>
        <input type="number" name="plan_duration" id="plan_duration" class="form-control" required>
    </div>

    <div class="text-end">
        <button type="button" class="btn btn-danger" data-bs-dismiss="modal">{{__('main.cancel')}}</button>
        <button type="submit" class="btn btn-primary">{{__('main.save')}}</button>
    </div>
</form>
