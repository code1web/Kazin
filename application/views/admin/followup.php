<?php include('admin_head_css.php'); ?>

<div class="page-wrapper">
        <div class="container-fluid">
            <div class="page-content-wrapper">
                <div class="page-content">
                    <div class="page-bar">
						<div class="row page-titles">
							<div class="col-lg-2 col-sm-6  col-6 align-self-center">
								<h4 class="text-themecolor">Timeline</h4>
							</div>
							<div class="col-lg-6 only-for-dashbord">
							</div>
							<div class="col-lg-4 col-sm-6 col-6 align-self-center text-end">
								<div class="d-flex justify-content-end align-items-center">
									<ol class="breadcrumb justify-content-end">
										<li class="breadcrumb-item"><a href="<?php echo base_url('dashboard'); ?>">Home</a></li>
										<li class="breadcrumb-item"><a href="<?php echo base_url('enquiry-followup'); ?>">Queryboard</a></li>
										<li class="breadcrumb-item"><a href="">Timeline</a></li>
									</ol>
								</div>
							</div>
						</div>
                    </div>			
				<?php echo $this->session->flashdata('message'); unset($_SESSION['message']); 
					//$key = array_search('Confirm', array_column($followups, 'followup_status'));
					//$display = 'none';
					//if($key !== True && !is_numeric($key)){ 
						//$display = 'block';
					//}

				?>						
                     <div class="row">
                         <div class="col-sm-12" style="">
							<div class="card-box">
								
							<form method="post">
								<div class="card-body row">
								    
						            <div class="col-lg-4 p-t-20"> 
						              <div class = "mdl-textfield mdl-js-textfield mdl-textfield--floating-label txt-full-width">
										  <label class = "mdl-textfield__label">Query No</label>		 	 
										<?php echo form_input(['name'=>'enquiry_no','id'=>'enquiry_no', 'class'=>'mdl-textfield__input', 'value'=>$followup->enquiry_no, 'readonly'=>'True'])?>			 
					                  
									  </div>
						            </div>								    
								    
						            <div class="col-lg-4 p-t-20"> 
						              <div class = "mdl-textfield mdl-js-textfield mdl-textfield--floating-label txt-full-width">
										  <label class = "mdl-textfield__label">Mode</label>		 	 
							<?php echo form_input(['name'=>'mode','id'=>'mode','required'=>'required', 'class'=>'mdl-textfield__input', 'value'=>$followup->mode, 'readonly'=>'True'])?>			 
					                  
									  </div>
						            </div>							
							
						            <div class="col-lg-4 p-t-20"> 
						              <div class = "mdl-textfield mdl-js-textfield mdl-textfield--floating-label txt-full-width">
										  <label class = "mdl-textfield__label">Company</label>	 	 
							<?php echo form_input(['name'=>'company','id'=>'company','required'=>'required', 'class'=>'mdl-textfield__input', 'value'=>$followup->name, 'readonly'=>'True'])?>			 
					                  </div>
						            </div>

						            <div class="col-lg-4 p-t-20"> 
						              <div class = "mdl-textfield mdl-js-textfield mdl-textfield--floating-label txt-full-width">
										  <label class = "mdl-textfield__label">Agent</label> 	 	 
							<?php echo form_input(['name'=>'agent','id' =>'agent','required'=>'required', 'class'=>'mdl-textfield__input', 'value'=>$followup->contact_person, 'readonly'=>'True'])?>			 
					                  </div>
						            </div>                                                                
                                <!-- <div class="row card-body" style="width: 100%;"> -->
                                                            
						            <div class="col-lg-4 p-t-20"> 
						              <div class = "mdl-textfield mdl-js-textfield mdl-textfield--floating-label txt-full-width">			 
					                
										  <label class = "mdl-textfield__label">Enquiry Type</label> 		 	 
									<?php echo form_input(['name'=>'enquiry_type','id'=>'enquiry_type','required'=>'required', 'class'=>'mdl-textfield__input', 'value'=>$followup->enquiry_type, 'readonly'=>'True'])?>    
					                  </div>
						            </div>
							
						            <div class="col-lg-4 p-t-20"> 
						              <div class = "mdl-textfield mdl-js-textfield mdl-textfield--floating-label txt-full-width">			 
					                
										  <label class = "mdl-textfield__label">Status</label>	
										  <?php 
										  $status = $followup->status;
										  if($status === 'not-materialized'){
										      
										    $label = 'Dropped'; 
										  }
										  else{
										      $label = $status;
										  }
										  ?>
									<?php echo form_input(['name'=>'status','id'=>'status','required'=>'required', 'class'=>'mdl-textfield__input', 'value'=>$label, 'readonly'=>'True'])?>    
					                  </div>
						            </div>

						            <div class="col-lg-4 p-t-20"> 
						              <div class = "mdl-textfield mdl-js-textfield mdl-textfield--floating-label txt-full-width">			 
					                
										  <label class = "mdl-textfield__label">Previous Remark</label>		 	 
									<?php echo form_input(['name'=>'remark','id'=>'remark','required'=>'required','class'=>'mdl-textfield__input', 'value'=>$followup->remarks, 'readonly'=>'True'])?>    
					                  </div>
						            </div>
                                                            
							<!-- </div> -->
																
								<div class="col-lg-12 p-t-20"> 
                                                                    <div class="header"> <h3><b>Followup Started</b></h3></div>
								</div>
								<!--
						            <div class="col-lg-4 p-t-20"> 
						            <div class = "mdl-textfield mdl-js-textfield mdl-textfield--floating-label txt-full-width">			 
									<select name="followup_enquiry_type" id="followup_enquiry_type" class="mdl-textfield__input" required> 
									<option value=""></option>
									<option value="Product Sale">Product Sale</option>
									<option value="Repair">Repair</option>
									<option value="Installation">Installation</option>
									<option value="AMC">AMC</option>
									<option value="Demo">DEMO</option>
									<option value="Equipment Renter">Equipment Renter</option>
									<option value="Tender">Tender</option>
									<option value="Testing Services">Testing Services</option>									
									</select>    
										<label class = "mdl-textfield__label">Select Enquiry Type</label>		 	 
					                  </div>
						            </div> -->								
								
						            <div class="col-lg-3 p-t-20"> 
						            <div class = "mdl-textfield mdl-js-textfield mdl-textfield--floating-label txt-full-width">			 
										<label class = "mdl-textfield__label">Select Status</label>		 	 
								<select name="followup_status" id="followup_status" class="followup_status mdl-textfield__input" required> 
                                                                    <option value="pending">Pending</option>
                                                                    <option value="in-progress">In-progress</option>
                                                                    <option value="confirm">Confirm</option>
                                                                    <option value="not-materialized">Dropped</option>
                                                                </select>    
                                                            </div>
						            </div>								
								
								    <div class="col-lg-3 p-t-20" id="email_exchange_section"> 
						              <div class = "mdl-textfield mdl-js-textfield mdl-textfield--floating-label txt-full-width">			 
										  <label class = "mdl-textfield__label">Email Exchange</label>		 	 
                                        <input type="text" name="email_exchange" id="email_exchange" class="email_exchange mdl-textfield__input" <?= $this->session->userdata('type') == 5 ? '' : 'required' ?>>    
					                  </div>
						            </div>	
								    
						            <div class="col-lg-3 p-t-20" id="followup_date_section" style="display:none;"> 
						              <div class = "mdl-textfield mdl-js-textfield mdl-textfield--floating-label txt-full-width">			 
										  <label class = "mdl-textfield__label">Followup Date</label>		 	 
                                                                <input type="date" name="followup_date" class="mdl-textfield__input">    
					                  </div>
						            </div>				
						            
						            
								
						            <div class="col-lg-3 p-t-20"> 
						              <div class = "mdl-textfield mdl-js-textfield mdl-textfield--floating-label txt-full-width">
										  <label class = "mdl-textfield__label">Remarks</label>	 	 
										<textarea class="mdl-textfield__input followup_remarks" id="followup_remarks" name="followup_remarks" <?= $this->session->userdata('type') == 5 ? '' : 'required' ?>></textarea>		
					                  </div>
						            </div>				
						            
						            <div class="col-lg-3 p-t-20"> 
						              <div class = "mdl-textfield mdl-js-textfield mdl-textfield--floating-label txt-full-width">
										  <label class = "mdl-textfield__label">Sales Remarks</label>	 	 
										<textarea class="mdl-textfield__input sales_remarks" id="sales_remarks" name="sales_remarks"></textarea>		
					                  </div>
						            </div>
								
							         <div class="col-lg-12 p-t-20 text-center"> 
									    <?php 
    										$status = ['cancel-at-arrival','confirm'];
    										//if(!in_array($followup->status,$status) && $arrivals!=0){ 
    										if($arrivals==0){ 
    											echo form_submit(['name'=>'submit','id'=>'submit', 'class'=>'mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect m-b-10 m-r-20 btn-pink', 'value'=>'Submit']);
    										} 
										?>	
						            <input type="button" value="Cancel" name="" class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect m-b-10 m-r-20 btn-danger" onclick="window.location.href='<?=base_url(); ?>enquiry-followup';">
                                                                 </div>
								</div>
							</form>
							</div>
						</div>
					</div>
					
                     <div class="row">
                        <div class="col-md-12">
                            <div class="card card-box">
                                <div class="card-head">
                                    <header>All Timelines</header>
                                    <div class="tools">
	                                    <a class="t-collapse btn-color fa fa-chevron-down" href="javascript:;"></a>
                                    </div>
                                </div>
                                <div class="card-body">
                                    <div class="table-scrollable">
                                    <table class="table table-hover table-checkable order-column full-width" id="example4">
                                        <thead>
                                            <tr>
                                                        <th class="center">Sr.No</th>                                                        
                                                        <th class="center">Status</th>
                                                        <th class="center">Remark</th>
                                                        <th class="center">Date</th>		
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            $i=1;
                                            if(!empty($followups)) {
                                            foreach($followups as $detail) {
                                            ?>
                                            <tr class="odd gradeX">
                                                <td class="center"><?=$i++?></td>
                                                <td class="center"><?=ucfirst($detail->followup_status)?></td>
                                                <td class="center"><?=$detail->followup_remarks?></td>
                                                <td class="center"><?=date('d-m-Y',strtotime($detail->date))?></td>
                                            </tr>
                                            <?php } }?>	
                                        </tbody>
                                    </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div> 					
											</div>
                </div>
            </div>
            <!-- end page content -->
        </div>

<script>
document.getElementById('email_exchange').addEventListener('input', function () {
    let value = this.value;

    // Allow only digits using regex
    let regex = /^[0-9]*$/;

    if (!regex.test(value)) {
        this.value = value.replace(/[^0-9]/g, ''); 
    }
});
</script>
<script>
	$(document).ready(function(){
		$('#followup_remarks').keyup(function(e){	
		   if(e.keyCode == 32 && $(this).val().trim() == ""){
			   // user has pressed space
			   $(this).val("");
		   }
		});	
		
		$('.followup_status').on('change',function(){
		   var status_val = $(this).val();
		   
		   if(status_val == 'in-progress'){
		       $('.email_exchange').val('1');
		       $('.email_exchange').attr('required','required');
		       $('.followup_remarks').val('Quotation Send');
		   }else if(status_val == 'confirm'){
    	       $('.email_exchange').val('');
    	       $('.email_exchange').removeAttr('required');
    	       $('.followup_remarks').val('File Confirmed');
		   }else{
		       $('.email_exchange').val('');
		       $('.email_exchange').removeAttr('required');
		       $('.followup_remarks').val('');
		   }
		});
	});
</script>	
