# Work Order System

Here is the final workflow of the work order module development. Please review and acknowledge the requirements and let me know if there is any change required further.

## 1. Final Approval Matrix

These approvals are after commercial quote and provide a target date.

### AFMDC College — Outsourced

| Amount (PKR) | Portal approvals | Physical approvals |
| :--- | :--- | :--- |
| ≤ 25,000 | Manager Admin → Finance | None |
| >25K – 50K | COO → Finance | None |
| >50K – 300K | COO → Finance | ED |
| >300K | COO → Finance | ED → DMD |

### GBH — Outsourced

| Amount (PKR) | Portal approvals | Physical approvals |
| :--- | :--- | :--- |
| ≤ 100,000 | DGM → COO → Finance | None |
| >100K – 300K | DGM → COO → Finance | ED |
| >300K | DGM → COO → Finance | ED → DMD |

> **Note:** Physical approvals are the approvals took using the print out of the work order. We need to add a clause depending on the type of work order (AFMDC/GBH) on the print out of the work order as follows:
> 1. **AFMDC Work Order:** As per Clause No. 95(b) of the AFMDC DOP, work orders exceeding Rs. 50,000 up to Rs. 300,000 should duly signed by the Executive Director (ED).
> 2. **GBH Work Order:** As per Clause No. 5 of the GBH DOP, work orders exceeding Rs. 100,000 up to Rs. 300,000 should duly signed by the Executive Director (ED).

---

## 2. Operating Unit Identification

The operating unit OU (AFMDC/GBH) will be determined automatically from the requesting employee's department. An employee belonging to the department code (`1056`) would be automatically perceived as the GBH work order and rest will automatically be perceived as AFMDC work order.

## 3. Work Department Selection

User initiating the work order will select the service/work department. Relevant department’s HOD will approve or return the request with remarks.

## 4. Work Order Creation

* Work order number will automatically be generated as a unique number (primary key).
* Request start date will automatically create by current system date of server.
* Nature of the work order (`Normal` / `Urgent`) will be recorded.
* Detailed Description of the nature of job and work justification by user and originating dept, execution dept by system.

## 5. College Workflow — In-house Repair

`Employee / HOD → Relevant Department HOD → Manager Admin → Completion`

### Process
* Employee or HOD creates the work order.
* Request goes to the relevant department HOD.
* HOD reviews and recommends or rejects the request with remarks (remarks are mandatory in both situations).
* Recommended requests go to Manager Admin.
* Manager Admin approves or rejects.
* Approved work is assigned to the relevant maintenance department/person. *(We can integrate this with existing task management module which uses `Task.php` model).*
* Maintenance department performs the work.
* Execution remarks and completion details are entered by the relevant/execution dept HOD.
* Completion is acknowledged by the requester.
* No Commercial or Finance approval is required under the in-house process.

## 6. Outsourced Repair — Common Process

The same repairability process applies to AFMDC and GBH.

### 6.1 Step 1: Initiation
* Employee or HOD creates a repair request.
* The request is routed to the relevant department HOD.

### 6.2 Step 2: Repairability assessment
The relevant Department HOD determines whether the item is repairable or service can be given. Next, HOD will determine whether item/service can be given in-house or need to outsource.

**If not repairable:**
* HOD records the reason.
* HOD provides a recommendation.
* Request is returned to the employee.
* Employee receives a portal notification.
* The request can be closed or used to initiate a separate replacement/purchase process, subject to policy.

**If repairable, and need to outsource:**
* HOD records the recommendation.
* Request proceeds to Commercial Department.

### 6.3 Step 3: Commercial initial quotation
Commercial Department must be involved in every outsourced repair.

Before financial approval, Commercial must:
* Coordinate with vendors.
* Obtain an initial quotation or cost estimate.
* Enter the provisional approval amount.
* Record the tentative target date to get the item repaired.
* Forward the request for the applicable financial approval.
* The provisional amount determines the approval hierarchy.

### 6.4 Step 4: Financial approvals
* The applicable College or GBH financial approval matrix determines the required authorities.
* All approvals up to and including COO are performed through the Employee Portal.
* Approvals above COO (ED and DMD) are obtained physically using the printed work order.

### 6.5 Step 5: Finance approval
* Finance approval is mandatory for every outsourced repair, regardless of operating unit or amount. 
* Finance approval will be done through system, just how advance salary and overtime for certain employees are being recorded.

### 6.6 Step 6: Commercial final processing
After all applicable financial approvals and Finance evidence have been recorded, Commercial Department receives the request.

Commercial must:
* Confirm official estimated cost.
* Enter target completion date.
* Confirm vendor information.
* Record processing remarks.
* Once all required information is complete, Commercial moves the work order to `IN_PROGRESS`.

### 6.7 Step 7: Completion
Commercial’s designated responsible person records:
* Actual repair cost.
* Completion date.
* Work completion remarks.
* Completion evidence.
* The requester acknowledges completion according to the configured completion policy.

# Admin Work Order DOP Tables

There are some additional admin work order types which has custom limits according to the below matrix and their required approval workflow. We should build the user interfaces keeping these workflows in mind.

| Sr. # | Department | Departmental Activity Description | Limit (Financial / Non-Financial) | Initiating Authority | Approving Authority |
| :--- | :--- | :--- | :--- | :--- | :--- |
| **1** | Administration | Repair and maintenance expenses of college vehicle | Up to Rs. 15,000 | Admin | Manager Admin → Finance → COO |
| | | | Up to Rs. 100,000 | Admin | Manager Admin → Finance → COO |
| | | | Upto Rs. 300,000 | Admin | Manager Admin → Finance → COO → ED |
| | | | Upto Rs. 500,000 | Admin | Manager Admin → Finance → COO → ED → DMD |
| | | | Above Rs. 500,000 | Admin | Manager Admin → Finance → COO → ED → DMD → MT |
| **1 (a)** | Administration | Repair and maintenance expenses of Heavy vehicles of GBH | Up to Rs. 50,000 | Admin | Manager Admin → Finance → DGM Proj. GBH |
| | | | Up to Rs. 200,000 | Admin | Manager Admin → Finance → DGM Proj. GBH → COO |
| | | | Upto Rs. 300,000 | Admin | Manager Admin → Finance → DGM Proj. GBH → COO → ED |
| | | | Upto Rs. 500,000 | Admin | Manager Admin → Finance → DGM Proj. GBH → COO → ED → DMD |
| | | | Above Rs. 500,000 | Admin| Manager Admin → Finance → DGM Proj. GBH → COO + ED → DMD → MT |
| **2** | Administration | Repair and maintenance expenses of vehicles allotted to employees as per term and conditions of allotment policy | As per actual | Relevant HOD + DM Admin + SDM F&A + M Admin & Sec. | ED |
| **6** | Administration | Routine expenses on purchase of plants, clay pots, civil work, gardening/horticulture etc. | Upto Rs. 30,000 | Admin | Manager Admin → Finance |
| | | | Up to Rs. 100,000 | Admin | Manager Admin → Finance → COO |
| | | | Up to Rs. 500,000 | Admin | Manager Admin → Finance → COO → ED |
| | | | Above Rs. 500,000 | Admin | Manager Admin → Finance → COO → ED → DMD |