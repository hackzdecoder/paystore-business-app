SELECT clients.client_id,
        clients.name_of_franchisee,
        clients.email_address,
        requirements.company_name,
        availed_packages.package_name,
        availed_packages.years_of_term
FROM clients 

INNER JOIN contracts ON clients.contract_id = contracts.contract_id

INNER JOIN availed_packages ON clients.contract_id = availed_packages.contract_id

WHERE clients.contract_id = '06594d29038c7bc08c3fbf866d915f51'

&& clients.email_address = '725b73f3eed00cd7f09b2ed53c076a02'

&& contracts.contract_status = 1


-- Client Overall

SELECT * 

FROM clients 

INNER JOIN contracts ON clients.contract_id = contracts.contract_id

INNER JOIN availed_packages ON clients.contract_id = availed_packages.contract_id

WHERE clients.contract_id = '06594d29038c7bc08c3fbf866d915f51'

&& contracts.contract_status = 1






-- Renewal
SELECT clients.client_id, 
        clients.email_address,
        availed_packages.package_name,
        contracts.contract_status,
        contracts.application_type,
        contracts.end_contract,
        contracts.date_of_termination

FROM clients 

INNER JOIN (

SELECT availed_packages.id, 
        availed_packages.client_id, 
        availed_packages.package_name 

FROM availed_packages

WHERE availed_packages.client_id = '5b93205ebb0621bf1c2f50af9a0c179c'

ORDER BY id DESC LIMIT 1

) availed_packages ON (availed_packages.client_id = clients.client_id)            

INNER JOIN (

SELECT contracts.id, 
        contracts.client_id,
        contracts.contract_status,
        contracts.application_type,
        contracts.end_contract,
        contracts.date_of_termination

FROM contracts

WHERE contracts.client_id = '5b93205ebb0621bf1c2f50af9a0c179c'

ORDER BY id DESC LIMIT 1

) contracts ON (contracts.client_id = clients.client_id)            

WHERE

contracts.contract_status = 1 &&

(clients.client_id = '5b93205ebb0621bf1c2f50af9a0c179c' && clients.email_address = 'sagerpj311@gmail.com') &&

(availed_packages.package_name != 'ATM WITHDRAWAL' && availed_packages.package_name != 'CREDIT SWIPER' && contracts.application_type = 1)




-- Upgrade


SELECT clients.client_id, 
        clients.email_address,
        availed_packages.package_name,
        contracts.contract_status,
        contracts.application_type,
        contracts.end_contract,
        contracts.date_of_termination

FROM clients 

INNER JOIN (

    SELECT availed_packages.id, 
            availed_packages.client_id, 
            availed_packages.package_name 
            
    FROM availed_packages
        
    WHERE availed_packages.client_id = '5b93205ebb0621bf1c2f50af9a0c179c'
    
    ORDER BY id DESC LIMIT 1

) availed_packages ON (availed_packages.client_id = clients.client_id)            

INNER JOIN (

    SELECT contracts.id, 
            contracts.client_id,
            contracts.contract_status,
            contracts.application_type,
            contracts.end_contract,
            contracts.date_of_termination
            
    FROM contracts
        
    WHERE contracts.client_id = '5b93205ebb0621bf1c2f50af9a0c179c'
    
    ORDER BY id DESC LIMIT 1

) contracts ON (contracts.client_id = clients.client_id)            

WHERE

(clients.client_id = '5b93205ebb0621bf1c2f50af9a0c179c' && clients.email_address = 'sagerpj311@gmail.com') &&

(availed_packages.package_name != 'ATM WITHDRAWAL' && availed_packages.package_name != 'CREDIT SWIPER' && contracts.contract_status = 3)



-- Upgrade to

SELECT clients.client_id,
        clients.name_of_franchisee,
        clients.email_address,
        requirements.company_name,
        availed_packages.package_name,
        availed_packages.years_of_term
        
FROM clients 

INNER JOIN (

    SELECT availed_packages.id, 
            availed_packages.client_id, 
            availed_packages.package_name,
            availed_packages.years_of_term
            
    FROM availed_packages

    WHERE availed_packages.client_id = '5b93205ebb0621bf1c2f50af9a0c179c'

    ORDER BY id DESC LIMIT 1

) availed_packages ON (availed_packages.client_id = clients.client_id)

INNER JOIN (

    SELECT contracts.id, 
            contracts.client_id
            
    FROM contracts
        
    WHERE contracts.client_id = '5b93205ebb0621bf1c2f50af9a0c179c'
    
    ORDER BY id DESC LIMIT 1

) contracts ON (contracts.client_id = clients.client_id)

INNER JOIN requirements 

ON clients.client_id = requirements.client_id

WHERE clients.client_id = '5b93205ebb0621bf1c2f50af9a0c179c'

&& email_address = 'sagerpj311@gmail.com'

LIMIT 1