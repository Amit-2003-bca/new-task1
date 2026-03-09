<!-- Renew Membership Modal -->
<div class="modal fade" id="renewMembershipModal" tabindex="-1" aria-labelledby="renewMembershipLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <form id="renewMembershipForm">
        @csrf

        <div class="modal-header">
          <h5 class="modal-title" id="renewMembershipLabel">🔄 Renew Membership <span id="renew_membership_number" class="text-primary"></span></h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>

        <div class="modal-body">
          <input type="hidden" name="user_id" id="renew_user_id">
          <input type="hidden" name="user_membership_plan_id" id="renew_plan_id">
          <input type="hidden" name="temp_membership_plan_id" id="temp_renew_plan_id">
          <input type="hidden" name="user_membership_id" id="renew_membership_id">
          <input type="hidden"  id="temp_renew_amount">

          <div class="row">
            <div class="col-md-6 mb-3">
              <label>User Name</label>
              <input type="text" class="form-control" id="renew_user_name" readonly>
            </div>
            <div class="col-md-6 mb-3">
              <label>Email</label>
              <input type="text" class="form-control" id="renew_user_email" readonly>
            </div>
            


            <div class="col-md-6 mb-3">
              <label>Start Date</label>
              <input type="text" class="form-control datepicker" name="start_date" id="renew_start_date" autocomplete="off" required>
            </div>
            <div class="col-md-6 mb-3">
              <label>Expire Date</label>
              <input type="text" class="form-control datepicker" name="end_date" id="renew_end_date" autocomplete="off" required>
            </div>

            <div class="form-check mb-3">
                <input class="form-check-input" type="checkbox" value="" id="changePlanCheck">
                <label class="form-check-label" for="changePlanCheck">
                    Change Membership Plan
                </label>
            </div>
            <div class="row">
    <!-- Readonly Plan Input -->
    <div class="col-md-6 mb-3" id="planReadonlyDiv">
        <label>Plan</label>
        <input type="text" class="form-control" id="renew_plan_name" readonly>
    </div>

    <!-- Plan Dropdown -->
    <div class="col-md-6" id="planSelectDiv" style="display:none;">
        <label class="form-label">Membership Plan</label>
        <select name="membership_plan_id" class="form-select planDetail" id="renew_plan_select">
            <option value="">-- Select Plan --</option>
            @foreach($plans as $plan)
                <option value="{{ $plan->id }}" data-is-lifetime="{{ $plan->is_lifetime ? '1' : '0' }}">{{ $plan->name }}</option>
            @endforeach
        </select>
    </div>
</div>
            
          </div>

          <hr>
          <div class="card mb-4">
        <div class="card-header bg-warning text-dark">
            <h5 class="mt-10">Payment Details</h5>
        </div>
        <div class="card-body row g-3">
            <div class="col-md-4">
                <label class="form-label">Payment Type</label>
                <select name="payment_gateway" id="r_payment_gateway" class="form-select">
                    <option value="cash">Cash</option>
                    <option value="card">Card</option>
                    <option value="check">Check</option>
                    <option value="comp">Comp</option>
                </select>
            </div>

            <div class="col-md-4 payment-field" id="r_cash_amount_field">
                <label class="required form-label">Cash Amount</label>
                <input type="text" name="cash_amount" class="form-control" placeholder="Enter Amount" maxlength="16" autocomplete="off">
            </div>
            
            <div class="col-md-4 payment-field d-none" id="r_card_number_field">
                <label class="required form-label">Card Number</label>
                <input type="text" name="card_number" class="form-control" placeholder="Enter Last 4 Digits" maxlength="4" >
            </div>

            <div class="col-md-4 payment-field d-none" id="r_card_amount_field">
                <label class="required form-label">Card Amount</label>
                <input type="text" name="card_amount" class="form-control" placeholder="Enter Card Amount" maxlength="16" autocomplete="off">
            </div>

            <div class="col-md-4 payment-field d-none" id="r_check_number_field">
                <label class="form-label">Check Number</label>
                <input type="text" name="check_number" class="form-control" placeholder="Enter Check Number" maxlength="16">
            </div>

            <div class="col-md-4 payment-field d-none" id="r_check_date_field"> 
                    <label class="required form-label">Check Date</label>
                    <input type="date" name="check_date" id="r_check_date" class="form-control" autocomplete="off">
            </div>
            <div class="col-md-4 payment-field d-none" id="r_check_amount_field"> 
                    <label class="required form-label">Check Amount ($)</label>
                    <input type="text" name="check_amount" class="form-control" placeholder="Enter Check Amount ($)" autocomplete="off">
            </div>

            <div class="col-md-4" id="r_amount_paid_at_div">
                <label class="required form-label">Membership price ($)</label>
                <input type="text" name="renew_amount" id="plan_pricer" class="form-control" required>
            </div>

            

            <div class="col-md-4" id="r_toward_donation">
                <label class="form-label">Toward Donation ($)</label>
                <input type="text" name="toward_donation" id="toward_donation" class="form-control" placeholder="Enter Toward Donation ($)" autocomplete="off" >
            </div>

            <div class="col-md-4" id="r_toward_event">
                <label class="form-label">Toward Event ($)</label>
                <input type="text" name="toward_event" id="toward_event" class="form-control" placeholder="Enter Toward Event ($) " autocomplete="off" >
            </div>

            <div class="col-md-4" id="r_toward_store">
                <label class="form-label">Toward Store ($)</label>
                <input type="text" name="toward_store" id="toward_store" placeholder="Enter Toward Store ($)" class="form-control" autocomplete="off" >
            </div>

            <div class="col-md-4" id="r_miscellaneous">
                <label class="form-label">Miscellaneous ($)</label>
                <input type="text" name="miscellaneous" id="miscellaneous" placeholder="Enter Miscellaneous ($)" class="form-control" autocomplete="off" >
            </div>
            
            <div class="col-md-4">
                <label class="required form-label" id="r_paid_at_div">Paid On</label>
                <input type="text" name="paid_at" id="renew_paid_at" class="form-control datepicker" placeholder="MM-DD-YYYY" autocomplete="off" required>
            </div>
        </div>
    </div>
<div class="card mb-4">
        <div class="card-header bg-secondary text-white">
            <h5 class="required mt-10">Notes</h5>
        </div>
        <div class="card-body row">
            <div class="col-md-12">
                
                <textarea  id="" class="form-control" name="admin_notes" cols="10" rows="5" placeholder="Enter Notes" required></textarea>
                
            </div>
        </div>
    </div>
        </div>

        <div class="modal-footer">
            <button type="submit" class="btn btn-primary" id="renewSubmitBtn">
                <span class="spinner-border spinner-border-sm d-none" id="renewLoader" role="status" aria-hidden="true"></span>
                <span id="renewBtnText">Renew</span>
            </button>
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        </div>

      </form>
    </div>
  </div>
</div>
