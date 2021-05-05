@local @local_courserequest @javascript
Feature: Call course request form
  In order to test the course request function
  As a Moodle user
  I call the course request form, fill it and submit it

  Scenario: Call the course request form
    When I log in as "admin"
    And I am on site homepage
    And I turn editing mode on
    And I add the "HTML" block
    And I configure the "(new HTML block)" block
    And I set the field "Content" to "<p><a href='/local/courserequest/request.php'>Example Link</a></p>"
    And I press "Save changes"
    And I click on "Example Link" "link"
    Then I should see "Course request"
