<?php include('admin_head_css.php');?>
     <div class="page-wrapper">
        <!-- start page container -->
        <div class="container-fluid">
            <!-- start page content -->
            <div class="page-content-wrapper">
                <div class="page-bar">
                    <div class="row page-titles">
                        <div class="col-lg-3 col-sm-6  col-6 align-self-center">
                            <h4 class="text-themecolor">Edit New Airline</h4>
                        </div>
                        <div class="col-lg-2 only-for-dashbord">
                        </div>
                        <div class="col-lg-7 col-sm-6 col-6 align-self-center text-end">
                            <div class="d-flex justify-content-end align-items-center">
                                <ol class="breadcrumb justify-content-end">
                                    <li class="breadcrumb-item"><a href="<?php echo base_url('dashboard'); ?>">Home</a></li>
                                    <li class="breadcrumb-item"><a href="<?php echo base_url('all-flight'); ?>">Flight List</a></li>
                                    <li class="breadcrumb-item active">EDit New Airline</li>
                                </ol>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="page-content">
                    <?php echo $this->session->flashdata('message'); unset($_SESSION['message']); ?>
                    <div class="row">
                        <div class="col-sm-12">
                            <div class="card-box">
                                
                                <?php echo form_open('edit-airlines?id='.$this->input->get('id'));  ?>
                                <div class="card-body row">
                                    
                                    <div class="col-lg-4 p-t-20">
                                        <div
                                            class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label txt-full-width">
                                            <label class="mdl-textfield__label">Airline Name</label>
                                            <?php echo form_input(['name' => 'airline_name', 'id' => 'airline_name', 'class' => 'mdl-textfield__input', 'required' => 'required', 'placeholder'=> '', 'value' => $airlines->name]); ?>
                                            <?php echo form_error('airline_name'); ?>
                                        </div>
                                    </div>
                                    
                                    <div class="col-lg-4 p-t-20">
                                        <div
                                            class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label txt-full-width">
                                            <label class="mdl-textfield__label">Code</label>
                                            <?php echo form_input(['name' => 'code', 'id' => 'code', 'class' => 'mdl-textfield__input', 'required' => 'required','placeholder' => '', 'value' => $airlines->code]); ?>
                                            <?php echo form_error('code'); ?>
                                        </div>
                                    </div>

                                    <div class="col-lg-4 p-t-20"> 
                                        <label class = "mdl-textfield__label">Status</label>	 	 
                                        <div class = "mdl-textfield mdl-js-textfield mdl-textfield--floating-label txt-full-width">
                                            <select name="status" id="status" class="mdl-textfield__input" required> 
                                                <option value=""> </option>
                                                <option value="active" <?php if($airlines->status == 'active'){ echo "selected";}?>>Active</option>
                                                <option value="inactive" <?php if($airlines->status == 'inactive'){ echo "selected";}?>>Inactive</option>
                                            </select>			 
                                        </div>
                                    </div>

                                    <div class="col-lg-12 p-t-20 text-center">
                                        <?php echo form_submit(['name'=>'submit','id'=>'submit', 'class'=>'mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect m-b-10 m-r-20 btn-pink', 'value'=>'Submit']);?>
                                    </div>
                                </div>
                                <?php echo form_close(); ?>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
            <!-- end page content -->
        </div>
        <!-- end page container -->
    </div>